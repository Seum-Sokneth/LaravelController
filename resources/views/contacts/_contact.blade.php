<tr>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['id'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['name'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['gender'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['email'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['phone'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        {{ $contact['company'] }}
    </td>
    <td class="border-b border-gray-200 px-3 py-3">
        <a aria-label="Show contact" class="inline-flex items-center justify-center gap-1 rounded-md border px-2 py-1.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-cyan-700 text-cyan-700 hover:bg-cyan-700 hover:text-white" href="{{ route('contacts.show', ['id' => $key]) }}" title="Show">
            <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"></path>
                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"></path>
            </svg>
        </a>
        <a aria-label="Edit contact" class="inline-flex items-center justify-center gap-1 rounded-md border px-2 py-1.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-gray-500 text-gray-600 hover:bg-gray-600 hover:text-white" href="#" title="Edit">
            <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path>
                <path d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" fill-rule="evenodd"></path>
            </svg>
        </a>
        <a aria-label="Delete contact" class="inline-flex items-center justify-center gap-1 rounded-md border px-2 py-1.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-red-600 text-red-600 hover:bg-red-600 hover:text-white" data-delete-contact="" href="#" title="Delete">
            <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"></path>
                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"></path>
            </svg>
        </a>
    </td>
</tr>
