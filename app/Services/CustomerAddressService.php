<?php

namespace App\Services;

use App\Repositories\Contracts\CustomerAddressRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerAddressService extends BaseService
{
    protected CustomerAddressRepositoryInterface $addressRepository;

    public function __construct(CustomerAddressRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->addressRepository = $repository;
    }

    public function listForCustomer(int $customerId)
    {
        return $this->addressRepository->forCustomer($customerId);
    }

    public function createForCustomer(int $customerId, array $data)
    {
        return DB::transaction(function () use ($customerId, $data) {
            // First address for this customer is always default
            $isFirst = $this->addressRepository->forCustomer($customerId)->isEmpty();
            $data['customer_id'] = $customerId;
            $data['is_default'] = $isFirst ? true : ($data['is_default'] ?? false);

            if (! empty($data['is_default'])) {
                $this->addressRepository->clearDefault($customerId);
            }

            return $this->addressRepository->create($data);
        });
    }

    public function updateForCustomer(int $customerId, int $addressId, array $data)
    {
        $address = $this->addressRepository->findForCustomer($customerId, $addressId);

        if (! $address) {
            throw ValidationException::withMessages(['address' => ['Address not found.']]);
        }

        return DB::transaction(function () use ($customerId, $address, $data) {
            if (! empty($data['is_default'])) {
                $this->addressRepository->clearDefault($customerId);
            }

            return $this->addressRepository->update($address->id, $data);
        });
    }

    public function deleteForCustomer(int $customerId, int $addressId): bool
    {
        $address = $this->addressRepository->findForCustomer($customerId, $addressId);

        if (! $address) {
            throw ValidationException::withMessages(['address' => ['Address not found.']]);
        }

        return $this->addressRepository->delete($address->id);
    }

    public function setDefault(int $customerId, int $addressId)
    {
        $address = $this->addressRepository->findForCustomer($customerId, $addressId);

        if (! $address) {
            throw ValidationException::withMessages(['address' => ['Address not found.']]);
        }

        return DB::transaction(function () use ($customerId, $address) {
            $this->addressRepository->clearDefault($customerId);

            return $this->addressRepository->update($address->id, ['is_default' => true]);
        });
    }

    public function resolveForCheckout(int $customerId, ?int $addressId = null)
    {
        if ($addressId) {
            $address = $this->addressRepository->findForCustomer($customerId, $addressId);

            if (! $address) {
                throw ValidationException::withMessages(['customer_address_id' => ['Address not found.']]);
            }

            return $address;
        }

        $default = $this->addressRepository->defaultForCustomer($customerId);

        if (! $default) {
            throw ValidationException::withMessages(['customer_address_id' => ['No shipping address selected and no default address found.']]);
        }

        return $default;
    }
}