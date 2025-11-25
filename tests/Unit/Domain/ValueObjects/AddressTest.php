<?php

namespace Tests\Unit\Domain\ValueObjects;

use App\Domain\ValueObjects\Address;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class AddressTest extends TestCase
{
    public function test_can_create_valid_address()
    {
        $address = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $this->assertEquals('123 Main St', $address->street);
        $this->assertEquals('New York', $address->city);
        $this->assertEquals('NY', $address->state);
        $this->assertEquals('10001', $address->postalCode);
        $this->assertEquals('USA', $address->country);
    }

    public function test_throws_exception_for_empty_street()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Street cannot be empty');

        new Address(
            street: '',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );
    }

    public function test_throws_exception_for_invalid_postal_code()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid postal code format');

        new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: 'INVALID',
            country: 'USA'
        );
    }

    public function test_can_create_from_array()
    {
        $data = [
            'street' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'country' => 'USA',
        ];

        $address = Address::fromArray($data);

        $this->assertEquals('123 Main St', $address->street);
        $this->assertEquals('New York', $address->city);
    }

    public function test_can_convert_to_array()
    {
        $address = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $array = $address->toArray();

        $this->assertEquals([
            'street' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'country' => 'USA',
        ], $array);
    }

    public function test_can_convert_to_string()
    {
        $address = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $string = $address->toString();

        $this->assertEquals('123 Main St, New York, NY 10001, USA', $string);
    }

    public function test_equality_works_correctly()
    {
        $address1 = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $address2 = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $address3 = new Address(
            street: '456 Oak Ave',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $this->assertTrue($address1->equals($address2));
        $this->assertFalse($address1->equals($address3));
    }

    public function test_immutability_with_methods()
    {
        $original = new Address(
            street: '123 Main St',
            city: 'New York',
            state: 'NY',
            postalCode: '10001',
            country: 'USA'
        );

        $modified = $original->withStreet('456 Oak Ave');

        $this->assertEquals('123 Main St', $original->street);
        $this->assertEquals('456 Oak Ave', $modified->street);
        $this->assertNotSame($original, $modified);
    }
}
