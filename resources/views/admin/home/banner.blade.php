<!-- Banner Section -->
<div id="banner-section" class="section-content bg-white rounded-lg shadow-md p-2 mb-8">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-[#1D3664]">Banner Section</h2>
    <button id="addBannerBtn"
      class="bg-[#03A89C] text-white px-4 py-2 rounded-lg flex items-center">
      <i class="fas fa-plus mr-2"></i> Add New Banner
    </button>
  </div>

  <!-- Responsive Table -->
  <div class="overflow-x-auto">
    <table class="min-w-max w-full divide-y divide-gray-200">
      <thead class="hidden sm:table-header-group">
        <tr class="bg-gray-50">
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Heading</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sub Heading</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr>
      </thead>
      <tbody id="bannersTableBody" class="bg-white divide-y divide-gray-200">
        
        <!-- Row 1 -->
        <tr class="block sm:table-row mb-4 sm:mb-0 border sm:border-0 rounded-lg sm:rounded-none p-4 sm:p-0">
          <td data-label="Image" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <div class="h-12 w-20 bg-gray-200 rounded flex items-center justify-center">
              <i class="fas fa-image text-gray-400"></i>
            </div>
          </td>
          <td data-label="Heading" class="block sm:table-cell px-6 py-4 whitespace-nowrap font-semibold">Quality Healthcare</td>
          <td data-label="Sub Heading" class="block sm:table-cell px-6 py-4 whitespace-nowrap">Your health is our priority</td>
          <td data-label="Status" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <div class="relative inline-block w-10 mr-2 align-middle select-none">
              <input type="checkbox" id="toggle1"
                class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                checked />
              <label for="toggle1" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
            </div>
            <span class="text-green-600">Active</span>
          </td>
          <td data-label="Actions" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <button class="text-blue-500 hover:text-blue-700 mr-3">
              <i class="fas fa-edit"></i>
            </button>
            <button class="text-red-500 hover:text-red-700">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>

        <!-- Row 2 -->
        <tr class="block sm:table-row mb-4 sm:mb-0 border sm:border-0 rounded-lg sm:rounded-none p-4 sm:p-0">
          <td data-label="Image" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <div class="h-12 w-20 bg-gray-200 rounded flex items-center justify-center">
              <i class="fas fa-image text-gray-400"></i>
            </div>
          </td>
          <td data-label="Heading" class="block sm:table-cell px-6 py-4 whitespace-nowrap font-semibold">Medical Excellence</td>
          <td data-label="Sub Heading" class="block sm:table-cell px-6 py-4 whitespace-nowrap">Expert doctors and staff</td>
          <td data-label="Status" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <div class="relative inline-block w-10 mr-2 align-middle select-none">
              <input type="checkbox" id="toggle2"
                class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" />
              <label for="toggle2" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
            </div>
            <span class="text-red-600">Inactive</span>
          </td>
          <td data-label="Actions" class="block sm:table-cell px-6 py-4 whitespace-nowrap">
            <button class="text-blue-500 hover:text-blue-700 mr-3">
              <i class="fas fa-edit"></i>
            </button>
            <button class="text-red-500 hover:text-red-700">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>
