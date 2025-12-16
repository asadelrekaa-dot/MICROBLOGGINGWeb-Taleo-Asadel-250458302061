<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <x-card>
                    <div class="text-center">
                        <h3 class="text-gray-500 text-sm font-medium">Total Reports</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalReports }}</p>
                    </div>
                </x-card>

                <x-card>
                    <div class="text-center">
                        <h3 class="text-gray-500 text-sm font-medium">Today's Reports</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $todayReports }}</p>
                    </div>
                </x-card>

                <x-card>
                    <div class="text-center">
                        <h3 class="text-gray-500 text-sm font-medium">This Week</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $weekReports }}</p>
                    </div>
                </x-card>
            </div>

            <!-- Chart -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-card>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Reports Trend
                    </h3>
                    
                    <div class="relative" style="height: 400px;" wire:ignore>
                        <canvas id="reportsChart"></canvas>
                    </div>
                </x-card>
            </div>
        </div>
    </div>

    @script
    <script>
        
        $wire.on('chart-data-updated', (event) => {
            initChart('reportsChart', event.labels, event.data);
        });

        
        document.addEventListener('livewire:navigated', function() {
            const labels = @json($labels);
            const data = @json($chartData);
            initChart('reportsChart', labels, data);
        });

        
        if (typeof Livewire !== 'undefined') {
            Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
                succeed(({ snapshot, effect }) => {
                    const labels = @json($labels);
                    const data = @json($chartData);
                    initChart('reportsChart', labels, data);
                });
            });
        }

        
        setTimeout(() => {
            const labels = @json($labels);
            const data = @json($chartData);
            initChart('reportsChart', labels, data);
        }, 100);
    </script>
    @endscript
</div>