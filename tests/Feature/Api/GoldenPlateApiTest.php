<?php

namespace Tests\Feature\Api;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoldenPlateApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_register_returns_bearer_token(): void
    {
        $response = $this->postJson('/api/Auth/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.user.email', 'newuser@example.com');
    }

    public function test_api_login_returns_bearer_token(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@goldenplate.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $response = $this->postJson('/api/Auth/login', [
            'username' => 'Admin',
            'password' => 'admin123',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonStructure([
                'status',
                'isSuccess',
                'message',
                'data' => [
                    'token',
                    'expiresAt',
                    'tokenType',
                    'user' => [
                        'id',
                        'name',
                        'email',
                    ],
                ],
            ]);
    }

    public function test_product_store_accepts_simple_price_payload(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin2@goldenplate.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $token = $this->postJson('/api/Auth/login', [
            'username' => 'Admin',
            'password' => 'admin123',
        ])->json('data.token');

        $category = Category::create([
            'name' => 'Desserts',
            'description' => 'Sweet items',
        ]);

        $response = $this->withToken($token)->postJson('/api/Product', [
            'category_id' => $category->id,
            'name' => 'Cheesecake',
            'description' => 'New York cheesecake',
            'ingredients' => 'Cheese, sugar, biscuit',
            'discount' => 0,
            'price' => 500,
            'size' => 'Large',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.name', 'Cheesecake');

        $this->assertDatabaseHas('product_prices', [
            'price' => 500,
            'size' => 'Large',
        ]);
    }

    public function test_public_resources_can_be_fetched_by_id(): void
    {
        $category = Category::create([
            'name' => 'Public Category',
            'description' => 'Visible category',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Public Product',
            'description' => 'Visible product',
            'ingredients' => 'Ingredient',
            'discount' => 0,
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'name' => 'Review Customer',
            'phone' => '01012345678',
        ]);

        $review = $product->reviews()->create([
            'customer_id' => $customer->id,
            'rating' => 4,
            'comment' => 'Nice',
            'is_approved' => true,
        ]);

        $this->getJson('/api/Category/'.$category->id)
            ->assertOk()
            ->assertJsonPath('data.id', $category->id);

        $this->getJson('/api/Product/'.$product->id)
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.name', 'Public Product');

        $this->getJson('/api/Review/'.$review->id)
            ->assertOk()
            ->assertJsonPath('data.id', $review->id);
    }

    public function test_admin_resources_can_be_fetched_by_id(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Show Admin',
            'email' => 'show-admin@example.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $customer = Customer::create([
            'name' => 'Show Customer',
            'phone' => '01022223333',
        ]);

        $reservation = $customer->reservations()->create([
            'address' => 'Show Address',
            'number_of_guests' => 2,
            'reservation_date' => now()->addDay()->toDateString(),
            'reservation_time' => '18:30:00',
            'status' => 'pending',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'total_price' => 300,
            'status' => OrderStatus::Pending->value,
        ]);

        $this->actingAs($admin, 'sanctum')->getJson('/api/Customer/'.$customer->id)
            ->assertOk()
            ->assertJsonPath('data.id', $customer->id);

        $this->actingAs($admin, 'sanctum')->getJson('/api/Reservation/'.$reservation->id)
            ->assertOk()
            ->assertJsonPath('data.id', $reservation->id)
            ->assertJsonPath('data.address', 'Show Address');

        $this->actingAs($admin, 'sanctum')->getJson('/api/Order/'.$order->id)
            ->assertOk()
            ->assertJsonPath('data.id', $order->id);
    }

    public function test_profile_shows_only_authenticated_users_reservations(): void
    {
        $user = User::create([
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'phone' => '01055550000',
            'password' => Hash::make('password'),
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'phone' => '01066660000',
            'password' => Hash::make('password'),
        ]);

        $myCustomer = $user->customer()->create([
            'name' => $user->name,
            'phone' => $user->phone,
        ]);

        $otherCustomer = $otherUser->customer()->create([
            'name' => $otherUser->name,
            'phone' => $otherUser->phone,
        ]);

        $myCustomer->reservations()->create([
            'address' => 'My Address',
            'number_of_guests' => 2,
            'reservation_date' => now()->addDay()->toDateString(),
            'reservation_time' => '19:00:00',
            'status' => 'pending',
        ]);

        $otherCustomer->reservations()->create([
            'address' => 'Other Address',
            'number_of_guests' => 4,
            'reservation_date' => now()->addDay()->toDateString(),
            'reservation_time' => '20:00:00',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/Profile/reservations');

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true);

        $response->assertJsonMissing([
            'address' => 'Other Address',
        ]);
    }

    public function test_profile_can_update_email_phone_and_password(): void
    {
        $user = User::create([
            'name' => 'Profile Update User',
            'email' => 'profile-update@example.com',
            'phone' => '01011112222',
            'password' => Hash::make('password123'),
        ]);

        $user->customer()->create([
            'name' => $user->name,
            'phone' => $user->phone,
        ]);

        $response = $this->actingAs($user, 'sanctum')->patchJson('/api/Profile', [
            'email' => 'updated-profile@example.com',
            'phone' => '01033334444',
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.email', 'updated-profile@example.com')
            ->assertJsonPath('data.phone', '01033334444');

        $user->refresh();

        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertDatabaseHas('customers', [
            'user_id' => $user->id,
            'phone' => '01033334444',
        ]);
    }

    public function test_admin_can_show_all_reservations(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Reservation Admin',
            'email' => 'reservation-admin@example.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $firstCustomer = Customer::create([
            'name' => 'First Customer',
            'phone' => '01077770000',
        ]);

        $secondCustomer = Customer::create([
            'name' => 'Second Customer',
            'phone' => '01088880000',
        ]);

        $firstCustomer->reservations()->create([
            'address' => 'First Address',
            'number_of_guests' => 2,
            'reservation_date' => now()->addDay()->toDateString(),
            'reservation_time' => '18:00:00',
            'status' => 'pending',
        ]);

        $secondCustomer->reservations()->create([
            'address' => 'Second Address',
            'number_of_guests' => 3,
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/Reservation');

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonFragment(['address' => 'First Address'])
            ->assertJsonFragment(['address' => 'Second Address']);
    }

    public function test_reservation_creates_customer_automatically(): void
    {
        $response = $this->postJson('/api/Reservation', [
            'customerName' => 'Ahmed Ali',
            'customerPhone' => '01021245010',
            'customerCity' => 'Cairo',
            'numberOfGuests' => 4,
            'dateOnly' => now()->addDay()->format('Y-m-d'),
            'timeOnly' => '19:30:00',
            'notes' => 'Window seat',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.customer.phone', '01021245010');

        $this->assertDatabaseHas('customers', [
            'phone' => '01021245010',
            'name' => 'Ahmed Ali',
        ]);

        $this->assertDatabaseHas('reservations', [
            'number_of_guests' => 4,
        ]);
    }

    public function test_review_creates_customer_automatically(): void
    {
        $category = Category::create([
            'name' => 'Main Course',
            'description' => 'Food',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Grilled Chicken',
            'description' => 'Tender grilled chicken',
            'ingredients' => 'Chicken, spices',
            'discount' => 0,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/Review', [
            'customerName' => 'Sara Hussein',
            'customerPhone' => '01030000000',
            'productId' => $product->id,
            'rating' => 5,
            'comment' => 'Excellent food and service',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.customer.phone', '01030000000')
            ->assertJsonPath('data.productId', $product->id);

        $this->assertDatabaseHas('customers', [
            'phone' => '01030000000',
            'name' => 'Sara Hussein',
        ]);

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'rating' => 5,
        ]);
    }

    public function test_admin_can_update_product_collection_item(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Product Admin',
            'email' => 'product-admin@example.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $category = Category::create([
            'name' => 'Sandwiches',
            'description' => 'Food',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Old Burger',
            'description' => 'Old description',
            'ingredients' => 'Beef',
            'discount' => 0,
            'is_active' => true,
        ]);

        $product->prices()->create([
            'size' => 'Regular',
            'price' => 100,
        ]);

        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/Product/'.$product->id, [
            'name' => 'Golden Burger',
            'description' => 'Updated description',
            'discount' => 10,
            'price' => 150,
            'size' => 'Large',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.name', 'Golden Burger')
            ->assertJsonPath('data.priceList.0.size', 'Large');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Golden Burger',
            'discount' => 10,
        ]);

        $this->assertDatabaseMissing('product_prices', [
            'product_id' => $product->id,
            'size' => 'Regular',
            'price' => 100,
        ]);

        $this->assertDatabaseHas('product_prices', [
            'product_id' => $product->id,
            'size' => 'Large',
            'price' => 150,
        ]);
    }

    public function test_admin_can_update_order_status(): void
    {
        $adminRole = Role::findOrCreate('Admin', 'web');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@goldenplate.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole($adminRole);

        $token = $this->postJson('/api/Auth/login', [
            'username' => 'Admin',
            'password' => 'admin123',
        ])->json('data.token');

        $customer = Customer::create([
            'name' => 'Order Customer',
            'phone' => '01099999999',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'total_price' => 250,
            'status' => OrderStatus::Pending->value,
        ]);

        $response = $this->withToken($token)->patchJson('/api/Order/'.$order->id.'/status', [
            'status' => 'Delivered',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonPath('data.status', OrderStatus::Delivered->value);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatus::Delivered->value,
        ]);
    }
}
