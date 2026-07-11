<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div
          class="flex flex-col md:flex-row md:items-center md:justify-between gap-4"
        >
          <div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">
              ACACOMS Dashboard
            </h1>

            <p class="mt-2 text-gray-600">
              Adama City Administration Communication Management System
            </p>
          </div>

          <div class="bg-blue-600 text-white px-6 py-4 rounded-xl shadow">
            <p class="text-sm">Welcome</p>

            <h3 class="font-bold text-lg">Administrator</h3>
          </div>
        </div>
      </div>
    </header>

    <!-- Dashboard Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">System Modules</h2>

      <!-- Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Media Card -->
        <RouterLink
          to="/media"
          class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition duration-300 border border-transparent hover:border-blue-500"
        >
          <div class="flex justify-between items-start">
            <div>
              <h3 class="text-xl font-bold text-gray-800">Media Management</h3>

              <p class="mt-3 text-gray-600 text-sm leading-relaxed">
                Manage news, photos, videos, announcements and public
                information.
              </p>
            </div>

            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-8 w-8"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
          </div>

          <div class="mt-6 text-blue-600 font-semibold">Open Media →</div>
        </RouterLink>

        <!-- Complaint Card -->
        <RouterLink
          to="/complaint"
          class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition duration-300 border border-transparent hover:border-green-500"
        >
          <div class="flex justify-between items-start">
            <div>
              <h3 class="text-xl font-bold text-gray-800">
                Complaint Management
              </h3>

              <p class="mt-3 text-gray-600 text-sm leading-relaxed">
                Manage citizen complaints, feedback and responses.
              </p>
            </div>

            <div class="bg-green-100 text-green-600 p-3 rounded-full">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-8 w-8"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.8L3 20l1.8-4A7.7 7.7 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                />
              </svg>
            </div>
          </div>

          <div class="mt-6 text-green-600 font-semibold">Open Complaints →</div>
        </RouterLink>

        <!-- Users Card -->
        <div class="bg-white rounded-2xl shadow-md p-6">
          <h3 class="text-xl font-bold text-gray-800">User Management</h3>

          <p class="mt-3 text-gray-600 text-sm">
            Manage system users, roles and permissions.
          </p>

          <button
            class="mt-6 bg-gray-200 text-gray-500 px-4 py-2 rounded-lg cursor-not-allowed"
          >
            Coming Soon
          </button>
        </div>
      </div>

      <!-- Statistics Section -->
      <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-5 rounded-xl shadow">
          <h4 class="text-gray-500">Total News</h4>

          <p class="text-3xl font-bold text-blue-600 mt-2">0</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
          <h4 class="text-gray-500">Complaints</h4>

          <p class="text-3xl font-bold text-green-600 mt-2">0</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
          <h4 class="text-gray-500">Users</h4>

          <p class="text-3xl font-bold text-purple-600 mt-2">0</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
          <h4 class="text-gray-500">Visitors</h4>

          <p class="text-3xl font-bold text-orange-600 mt-2">0</p>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-gray-500 text-sm">
      © {{ new Date().getFullYear() }} ACACOMS - Adama City Administration
    </footer>
  </div>
</template>

<script setup></script>
