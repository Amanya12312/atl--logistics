<?php

use App\Models\User;
use App\Models\UserAddress;
use App\Models\CityZone;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseStock;

test('can create user address', function () {
    $user = User::factory()->create();
    $zone = CityZone::factory()->create();

    $addressData = [
        'city' => 'Москва',
        'street' => 'Тверская',
        'building' => '10',
        'apartment' => '5',
        'zip_code' => '123456',
    ];

    $response = $this->actingAs($user)
        ->post(route('profile.addresses.store'), $addressData);

    $response->assertStatus(200)
        ->assertJson(['success' => true]);

    expect(UserAddress::where('user_id', $user->id)->exists())->toBeTrue();
});

test('can create order with new logistics', function () {
    $user = User::factory()->create();
    $address = UserAddress::factory()->create(['user_id' => $user->id]);
    $zone = CityZone::factory()->create();
    $product = Product::factory()->create();
    $warehouse = Warehouse::factory()->create(['is_main' => true]);
    WarehouseStock::create([
        'warehouse_id' => $warehouse->id,
        'product_id' => $product->id,
        'quantity' => 10,
        'reserved' => 0,
    ]);

    $orderData = [
        'address_id' => $address->id,
        'zone_id' => $zone->id,
        'phone' => '+7(999)123-45-67',
        'notes' => 'Test order',
        'items' => [
            ['id' => $product->id, 'qty' => 2]
        ],
    ];

    $response = $this->actingAs($user)
        ->post(route('orders.store'), $orderData);

    $response->assertStatus(200)
        ->assertJson(['success' => true]);

    // Проверяем, что заказ создан
    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'address_id' => $address->id,
        'zone_id' => $zone->id,
        'phone' => '+7(999)123-45-67',
    ]);

    // Проверяем, что товар зарезервирован
    $stock = WarehouseStock::where('warehouse_id', $warehouse->id)
        ->where('product_id', $product->id)
        ->first();
    expect($stock->reserved)->toBe(2);
});