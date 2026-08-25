<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreAddressRequest;
use App\Http\Requests\Customer\UpdateAddressRequest;
use App\Http\Resources\CustomerAddressResource;
use App\Services\CustomerAddressService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CustomerAddressService $addressService
    ) {}

    public function index(Request $request)
    {
        $addresses = $this->addressService->listForCustomer($request->user()->id);

        return $this->successResponse(CustomerAddressResource::collection($addresses), 'Address list');
    }

    public function store(StoreAddressRequest $request)
    {
        $address = $this->addressService->createForCustomer($request->user()->id, $request->validated());

        return $this->successResponse(new CustomerAddressResource($address), 'Address created', 201);
    }

    public function update(UpdateAddressRequest $request, int $id)
    {
        try {
            $address = $this->addressService->updateForCustomer($request->user()->id, $id, $request->validated());
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new CustomerAddressResource($address), 'Address updated');
    }

    public function destroy(Request $request, int $id)
    {
        try {
            $this->addressService->deleteForCustomer($request->user()->id, $id);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(null, 'Address deleted');
    }

    public function setDefault(Request $request, int $id)
    {
        try {
            $address = $this->addressService->setDefault($request->user()->id, $id);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new CustomerAddressResource($address), 'Default address updated');
    }
}