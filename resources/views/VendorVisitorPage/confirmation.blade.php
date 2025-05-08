<div class="p-6 max-w-xl mx-auto bg-white rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-4">Confirm Visitor</h2>

    <form method="POST" action="{{ route('visitor.confirm.submit', $visitor->token) }}">
        @csrf

        <div class="mb-2"><strong>Name:</strong> {{ $visitor->name }}</div>
        <div class="mb-2"><strong>Email:</strong> {{ $visitor->email }}</div>
        <div class="mb-2"><strong>Phone:</strong> {{ $visitor->phone_number }}</div>
        <div class="mb-2"><strong>Address:</strong> {{ $visitor->address }}</div>
        <div class="mb-2"><strong>Agency:</strong> {{ $visitor->agency }}</div>
        <div class="mb-2"><strong>Category:</strong> {{ $visitor->category }}</div>

        <button class="mt-4 bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
            Sahkan Kehadiran
        </button>
    </form>
</div>
