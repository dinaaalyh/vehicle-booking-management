@extends('layouts.admin.app')

@section('title', 'Admin | BBM')

@section('content')
    <div>
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">Booking History</h1>
            </div>
        </div>
        <div>
            <div class="grid grid-cols-1">
                <div class="flex flex-col">
                    <div class="lg:-mx-8">
                        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                            <div class="overflow-hidden border border-gray-200 rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200 ">
                                    <thead class="bg-orange-600 ">
                                        <tr>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                No
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Vehicle
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Cost
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Volume
                                            </th>
                                            <th scope="col"
                                                class="hidden lg:table-cell px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Fuel Type
                                            </th>
                                            <th scope="col"
                                                class="hidden lg:table-cell px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Odometer
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Description
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Receipt
                                            </th>
                                            <th scope="col"
                                                class="px-4 py-3.5 text-sm font-normal text-center text-gray-100 ">
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200  ">
                                        <tr>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center ">
                                                1</td>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center ">
                                                HINO RK - AE13892</td>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center ">
                                                Rp 31.211.000</td>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center ">
                                                20 Liter</td>
                                            <td class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center ">
                                                Solar</td>
                                            <td class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center ">
                                                12314</td>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center ">
                                                Perjalanan dinas</td>
                                            <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                                <div class="flex justify-center items-center h-full">
                                                    <img class="w-10 h-10 rounded"
                                                        src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                                                        alt="Default avatar">
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-center">
                                                <button
                                                    class="text-gray-500 px-1 transition-colors duration-200   hover:text-indigo-500 focus:outline-none">
                                                    Update
                                                </button>
                                                <button
                                                    class="text-gray-500 px-1 transition-colors duration-200   hover:text-indigo-500 focus:outline-none">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
