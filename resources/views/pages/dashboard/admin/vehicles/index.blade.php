@extends('layouts.admin.app')

@section('title', 'Admin | Kendaraan')

@section('content')
    <div>
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">Vehicle Management</h1>
            </div>
            <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
                <button
                    class="px-3 py-2 lg:gap-x-2 font-medium text-md inline-flex items-center justify-center rounded-lg leading-5 transition bg-white border-2  border-gray-200 hover:border-gray-300  text-gray-400 ">
                    <svg class="fill-current shrink-0 xs:hidden" width="16" height="16" viewBox="0 0 16 16">
                        <path
                            d="M15 7H9V1c0-.6-.4-1-1-1S7 .4 7 1v6H1c-.6 0-1 .4-1 1s.4 1 1 1h6v6c0 .6.4 1 1 1s1-.4 1-1V9h6c.6 0 1-.4 1-1s-.4-1-1-1z" />
                    </svg>
                    <span class="hidden lg:block">New data</span>
                </button>
            </div>
        </div>
        <div class="lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-orange-600">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    No
                                </th>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    Vehicle Name
                                </th>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    License Plate
                                </th>
                                <th scope="col"
                                    class="hidden lg:table-cell px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    VIN
                                </th>
                                <th scope="col"
                                    class="hidden lg:table-cell px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    Year
                                </th>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    Image
                                </th>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    Ownership Status
                                </th>
                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-center text-gray-100">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">1</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">HINO RK-21</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">AE2829C</td>
                                <td
                                    class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    4S3B1OCP9NSI9</td>
                                <td
                                    class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    2002</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    <div class="flex justify-center items-center h-full">
                                        <img class="w-10 h-10 rounded"
                                            src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                                            alt="Default avatar">
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">Company-Owned
                                </td>
                                <td class="px-2 py-4 text-sm text-center">
                                    <button
                                        class="text-gray-500 transition-colors duration-200 hover:text-indigo-500 focus:outline-none">Update</button>
                                    <button
                                        class="text-gray-500 transition-colors duration-200 hover:text-indigo-500 focus:outline-none">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">2</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">Honda Civic</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">CF3934R</td>
                                <td
                                    class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    4S3B1OCP9NSI9</td>
                                <td
                                    class="hidden lg:table-cell px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    2002</td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">
                                    <div class="flex justify-center items-center h-full">
                                        <img class="w-10 h-10 rounded"
                                            src="https://flowbite.com/docs/images/people/profile-picture-5.jpg"
                                            alt="Default avatar">
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-500 text-center whitespace-nowrap">Company-Owned
                                </td>
                                <td class="px-2 py-4 text-sm text-center">
                                    <button
                                        class="text-gray-500 transition-colors duration-200 hover:text-indigo-500 focus:outline-none">Update</button>
                                    <button
                                        class="text-gray-500 transition-colors duration-200 hover:text-indigo-500 focus:outline-none">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
@endsection
