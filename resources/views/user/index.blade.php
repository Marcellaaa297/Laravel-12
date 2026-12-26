<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-100 py-10 px-6">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8">

        <div class="flex justify-between items-start mb-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Data User
                </h2>
                <p class="text-gray-500">
                    Daftar pengguna yang terdaftar
                </p>
            </div>
            <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Tambah User
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-blue-600 text-white">
                        <th class="px-6 py-4 rounded-tl-lg">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4 rounded-tr-lg">Email</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @foreach($users as $key => $u)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-6 py-4 text-gray-600">
                            {{ $users->firstItem() + $key }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $u->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $u->email }}
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>
</div>