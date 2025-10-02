<x-app>
    @section('content')
    <div class="container mx-auto pt-30 pb-70 max-w-lg">
        <h2 class="text-2xl font-bold text-center mb-6">Izmena ličnih podataka</h2>

        @if(session('success'))
            <div class="mb-4 text-green-500 bg-green-100 p-2 rounded">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="Name" class="block text-gray-700 font-semibold mb-2">Ime:</label>
                <input type="text" id="Name" name="Name" value="{{ old('Name', $user->Name) }}" class="w-full border rounded-lg p-2" required>
                @error('Name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="Surname" class="block text-gray-700 font-semibold mb-2">Prezime:</label>
                <input type="text" id="Surname" name="Surname" value="{{ old('Surname', $user->Surname) }}" class="w-full border rounded-lg p-2" required>
                @error('Surname')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="Email" class="block text-gray-700 font-semibold mb-2">Email:</label>
                <input type="email" id="Email" name="Email" value="{{ old('Email', $user->Email) }}" class="w-full border rounded-lg p-2" required>
                @error('Email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="Phone" class="block text-gray-700 font-semibold mb-2">Telefon:</label>
                <input type="text" id="Phone" name="Phone" value="{{ old('Phone', $user->Phone) }}" class="w-full border rounded-lg p-2">
                @error('Phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <hr class="my-6">

            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-semibold mb-2">Nova lozinka (opciono):</label>
                <input type="password" id="password" name="password" class="w-full border rounded-lg p-2" autocomplete="new-password">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Potvrdi novu lozinku:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full border rounded-lg p-2" autocomplete="new-password">
            </div>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
                Sačuvaj promene
            </button>
        </form>
    </div>
    @endsection
</x-app>
