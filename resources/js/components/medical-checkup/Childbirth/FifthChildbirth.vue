<template>
    <div>
        <div class="flex flex-col gap-y-6">
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Assesment</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        <!-- {{ $appointment->medicalCheckup?->childbirth?->complaint }} -->
                        ---
                    </p>
                </div>
            </fieldset>
            <fieldset class="border border-solid border-gray-300 p-3">
                <legend class="text-lg font-bold">Penatalaksanaan Kala 5</legend>
                <div class="mt-1 relative">
                    <h2 class="text-md font-medium">Rincian</h2>
                    <p class="mt-1 text-sm block w-full py-2.5 dark:bg-gray-700 dark:text-white text-black placeholder-gray-500 dark:placeholder-gray-400 rounded-md shadow-sm border border-gray-300 px-3 dark:border-gray-700 sm:text-sm">
                        <!-- {{ $appointment->medicalCheckup?->childbirth?->complaint }} -->
                        ---
                    </p>
                </div>
            </fieldset>
            <div class="block">
                <div class="flex justify-start mb-4">
                    <h1 class="text-lg font-bold">Resep Obat</h1>
                </div>

                <!-- @if(isset($appointment->medicalCheckup) && count(collect($appointment->medicalCheckup->prescriptions)->where('childbirth_key', 5)) > 0) -->
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left rtl:text-right text-black dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    No
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Nama Obat
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Dosis
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Durasi
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Waktu
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Rentan Dosis
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Catatan
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- @foreach(collect($appointment->medicalCheckup->prescriptions)->where('childbirth_key', 5) as $index => $prescription) -->
                            <tr class="odd:bg-white odd:hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:hover:bg-gray-100 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <!-- {{ $loop->index + 1 }} -->
                                    ---
                                </th>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->medicine->name }} -->
                                    ---
                                </td>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->dosage }} -->
                                    ---
                                </td>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->day }} -->
                                    ---
                                </td>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->time }} -->
                                    ---
                                </td>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->dose_interval }} -->
                                    ---
                                </td>
                                <td class="px-6 py-4">
                                    <!-- {{ $prescription->comment }} -->
                                    ---
                                </td>
                            </tr>
                            <!-- @endforeach -->
                        </tbody>
                    </table>
                </div>
                <!-- @endif -->
            </div>
        </div>
    </div>
</template>
