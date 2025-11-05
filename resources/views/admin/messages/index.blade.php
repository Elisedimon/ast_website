<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-6">

        <h1 class="text-3xl font-bold text-blue-700 mb-8">Messages reçus</h1>

        <table class="w-full bg-white rounded-lg shadow-lg overflow-hidden">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">Nom</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Téléphone</th>
                    <th class="py-3 px-4 text-left">Message</th>
                    <th class="py-3 px-4 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                <tr class="border-b hover:bg-gray-100">
                    <td class="py-3 px-4">{{ $msg->name }}</td>
                    <td class="py-3 px-4">{{ $msg->email }}</td>
                    <td class="py-3 px-4">{{ $msg->phone ?? '---' }}</td>
                    <td class="py-3 px-4">{{ $msg->message }}</td>
                    <td class="py-3 px-4">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $messages->links() }}
        </div>

    </div>
</x-app-layout>
