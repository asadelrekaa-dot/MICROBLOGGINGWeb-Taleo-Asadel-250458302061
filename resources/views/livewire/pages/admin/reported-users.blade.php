<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reported Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Reported Users List
                    </h3>

                    {{-- HAPUS wire:ignore atau pindahkan --}}
                    <div class="overflow-x-auto">
                        <table id="reportedUsersTable" class="display w-full">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reported User</th>
                                    <th>Reporter</th>
                                    <th>Reason</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reportedUsers as $report)
                                    <tr>
                                        <td>{{ $report->id }}</td>
                                        <td>{{ $report->reporter->name }}</td>
                                        <td>{{ $report->reporter->name }}</td>
                                        <td>{{ $report->reason }}</td>
                                        <td>
                                            <button 
                                            {{-- Mengirim custom event bernama --}}
                                                @click="$dispatch('confirm-delete-post-report', { id: {{ $report->id }} })" 
                                                class="text-red-600 hover:underline ml-4">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
    
    <x-sweet-alert.confirm-delete-post-report />

    {{-- Script untuk reinitialize DataTable setelah delete --}}
    @push('scripts')
    <script>
        let table;
        
        document.addEventListener('DOMContentLoaded', function() {
            initDataTable();
        });

        function initDataTable() {
            if ($.fn.DataTable.isDataTable('#reportedUsersTable')) {
                $('#reportedUsersTable').DataTable().destroy();
            }
            
            table = $('#reportedUsersTable').DataTable({
                responsive: true,
                order: [[0, 'desc']]
            });
        }

        // 
        Livewire.on('reportDeleted', () => {
            setTimeout(() => {
                initDataTable();
            }, 100);
        });
    </script>
    @endpush
</div>
