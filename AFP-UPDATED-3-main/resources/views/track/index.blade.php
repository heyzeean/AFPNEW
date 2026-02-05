<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title ?? 'Documents' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6">

                    @if(isset($documents) && $documents->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 border">Title</th>
                                        <th class="px-4 py-2 border">From</th>
                                        <th class="px-4 py-2 border">Status</th>
                                        <th class="px-4 py-2 border">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach($documents as $doc)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 border">
                                                {{ $doc->title }}
                                            </td>
                                            <td class="px-4 py-2 border">
                                                {{ $doc->from ?? '—' }}
                                            </td>
                                            <td class="px-4 py-2 border capitalize">
                                                {{ $doc->status }}
                                            </td>
                                            <td class="px-4 py-2 border">
                                                {{ $doc->created_at->format('M d, Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center">
                            No records found.
                        </p>
                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
