<div class="grid grid-cols-1 gap-4 md:grid-cols-12">
    <div class="min-w-0 md:col-span-6">
    </div>
    <div class="min-w-0 md:col-span-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="min-w-0 md:col-span-6">
                @includeUnless(empty($companies_data), 'contacts._company-selection')
            </div>
            <div class="min-w-0 md:col-span-6">
                <div class="flex items-stretch mb-4">
                    <input aria-label="Search contacts" class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="contact-search" placeholder="Search..." type="search"/>
                    <div class="flex shrink-0 gap-1 pl-1">
                        <button aria-label="Reset filters" class="inline-flex items-center justify-center gap-1 rounded-md border px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-gray-500 text-gray-600 hover:bg-gray-600 hover:text-white" data-reset-filters="" type="button">
                            <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" fill-rule="evenodd"></path>
                <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"></path>
                            </svg>
                        </button>
                        <button aria-label="Search contacts" class="inline-flex items-center justify-center gap-1 rounded-md border px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 border-gray-500 text-gray-600 hover:bg-gray-600 hover:text-white" data-search="" id="button-addon2" type="button">
                            <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.5 4.482c1.664-1.673 5.825 1.254 0 5.018-5.825-3.764-1.664-6.69 0-5.018"></path>
                <path d="M13 6.5a6.47 6.47 0 0 1-1.258 3.844q.06.044.115.098l3.85 3.85a1 1 0 0 1-1.414 1.415l-3.85-3.85a1 1 0 0 1-.1-.115h.002A6.5 6.5 0 1 1 13 6.5M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11"></path>
            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
