@extends('layouts.main')
@section('content')
<main class="py-10">
<div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
    <div class="min-w-0 md:col-span-12">
    <div class="overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">
    <div class="border-b border-gray-200 bg-gray-50 px-5 py-4 m-0">
        <div class="flex items-center justify-between gap-3">
        <h4 class="text-xl font-semibold">
        All Contacts
        </h4>
        <div class="m-0">
        <a class="inline-flex items-center justify-center gap-1 rounded-md border px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-green-700 bg-green-700 text-white hover:bg-green-800" href="{{ route('contacts.create') }}">
        <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z">
            </path>
            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4">
            </path>
        </svg>
        Add New
        </a>
        </div>
        </div>
    </div>
    <div class="p-5">
        @include('contacts._company-filter')

        <div class="overflow-x-auto">
        <table class="w-full border-collapse whitespace-nowrap text-left text-sm [&amp;_tbody_tr:nth-child(odd)]:bg-gray-50 [&amp;_tbody_tr:hover]:bg-gray-100">
        <thead class="bg-gray-100 text-gray-800">
        <tr>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            #
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Name
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Gender
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Email
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Phone
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Company
            </th>
            <th class="border-b border-gray-200 px-3 py-3 font-semibold" scope="col">
            Actions
            </th>
        </tr>
        </thead>
        {{-- Option A: @each --}}
        <tbody>
            @each('contacts._contact', $data, 'contact', 'contacts._empty')
        </tbody>

        {{-- Option B: replace the <tbody> above with this
        <tbody>
            @if (empty($data))
                @include('contacts._empty')
            @else
                @foreach ($data as $key => $contact)
                    @include('contacts._contact', ['contact' => $contact, 'key' => $key])
                @endforeach
            @endif
        </tbody>
        --}}
        </table>
        </div>
        <nav aria-label="Pagination (static example)" class="mt-4">
        <ul class="flex flex-wrap items-center gap-1 justify-center">
        <li class="pointer-events-none opacity-50">
        <a aria-disabled="true" class="inline-flex rounded-md border border-gray-300 px-3 py-2 text-sm text-blue-600 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-blue-600" href="#" tabindex="-1">
            Previous
        </a>
        </li>
        <li class="">
        <a class="inline-flex rounded-md border border-gray-300 px-3 py-2 text-sm text-blue-600 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-blue-600" href="#">
            1
        </a>
        </li>
        <li class="">
        <a class="inline-flex rounded-md border border-gray-300 px-3 py-2 text-sm text-blue-600 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-blue-600" href="#">
            2
        </a>
        </li>
        <li class="">
        <a class="inline-flex rounded-md border border-gray-300 px-3 py-2 text-sm text-blue-600 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-blue-600" href="#">
            3
        </a>
        </li>
        <li class="">
        <a class="inline-flex rounded-md border border-gray-300 px-3 py-2 text-sm text-blue-600 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-blue-600" href="#">
            Next
        </a>
        </li>
        </ul>
        </nav>
    </div>
    </div>
    </div>
    </div>
</div>
</main>
@endsection
