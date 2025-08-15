<div
    x-data="assetTableData({
        primaryColor: '{{ $primaryColor }}',
        initialAssets: {{ Js::from($assets) }} {{-- Pass all assets directly from PHP --}}
    })"
    class="card h-100 shadow-sm border-0"
    style="font-family: 'Poppins', sans-serif;"
>
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3 justify-content-between">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" :style="{ color: primaryColor, width: '24px', height: '24px' }">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </div>
                <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">ALL ASSETS</h5>
            </div>

            {{-- Filter Switcher using Alpine.js --}}
            <div class="btn-group" role="group" aria-label="Asset Type Filter">
                <button
                    type="button"
                    class="btn btn-outline-primary btn-sm"
                    :class="{ 'active-filter': filterType === 'all' }"
                    @click="filterType = 'all';"
                >All</button>

                <button
                    type="button"
                    class="btn btn-outline-primary btn-sm"
                    :class="{ 'active-filter': filterType === 'Physical Asset' }"
                    @click="filterType = 'Physical Asset';"
                >Physical</button>

                <button
                    type="button"
                    class="btn btn-outline-primary btn-sm"
                    :class="{ 'active-filter': filterType === 'Digital Asset' }"
                    @click="filterType = 'Digital Asset';"
                >Digital</button>
            </div>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr :style="{ backgroundColor: primaryColor }">
                        <th scope="col" class="text-white text-nowrap">ASSET ID</th>
                        <th scope="col" class="text-white text-nowrap">IMAGE</th>
                        <th scope="col" class="text-white text-nowrap">ASSET NAME</th>
                        <th scope="col" class="text-white text-nowrap">ASSET TYPE</th>
                        <th scope="col" class="text-white text-nowrap">PURCHASE DATE</th>
                        <th scope="col" class="text-white text-nowrap">PURCHASE COST</th>
                        <th scope="col" class="text-white text-nowrap">ASSIGNED STAFF</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-if="filteredAssets.length === 0">
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No asset data found for this type.</td>
                        </tr>
                    </template>
                    <template x-for="asset in filteredAssets" :key="asset.id">
                        <tr>
                            <td class="fw-bold text-nowrap" x-text="asset.id"></td>
                            <td>
                                <div class="rounded-circle overflow-hidden" style="width: 40px; height: 40px;">
                                    <img 
                                        :src="asset.image" 
                                        alt="Asset image" 
                                        class="w-100 h-100 object-fit-cover"
                                        onerror="this.src='https://via.placeholder.com/40'"
                                    >
                                </div>
                            </td>
                            <td class="text-nowrap" x-text="asset.name"></td>
                            <td class="text-nowrap" x-text="asset.type"></td>
                            <td class="text-nowrap" x-text="asset.purchase_date"></td>
                            <td class="text-nowrap" x-text="'Tsh. ' + formatCurrency(asset.purchase_cost)"></td>
                            <td class="text-nowrap" x-text="asset.assigned_staff"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="/asset" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               :style="{ backgroundColor: primaryColor, borderColor: primaryColor }" style="min-width: 120px; height: 38px;">
                View All Assets &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('assetTableData', ({ primaryColor, initialAssets }) => ({
            primaryColor: primaryColor,
            filterType: 'all', // Initial filter state
            allAssets: initialAssets, // Store the complete list of assets

            // Computed property: This function will re-run whenever filterType or allAssets changes
            get filteredAssets() {
                if (this.filterType === 'all') {
                    return this.allAssets;
                }
                return this.allAssets.filter(asset => asset.type === this.filterType);
            },

            // Helper function for currency formatting
            formatCurrency(amount) {
                return parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        }));
    });
</script>