@php
    $book ??= null;
    $method ??= null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method)
        @method($method)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <x-input-label for="title" value="Judul" />
            <x-text-input
                id="title"
                name="title"
                type="text"
                class="mt-1 block w-full"
                :value="old('title', $book?->title)"
                required
            />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="author" value="Penulis" />
            <x-text-input
                id="author"
                name="author"
                type="text"
                class="mt-1 block w-full"
                :value="old('author', $book?->author)"
                required
            />
            <x-input-error :messages="$errors->get('author')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="year" value="Tahun" />
            <x-text-input
                id="year"
                name="year"
                type="number"
                class="mt-1 block w-full"
                :value="old('year', $book?->year)"
                required
            />
            <x-input-error :messages="$errors->get('year')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="bookshelf_id" value="Rak Buku" />
            <x-select-input id="bookshelf_id" name="bookshelf_id" class="mt-1 block w-full" required>
                <option value="">Pilih rak</option>
                @foreach ($bookshelves as $bookshelf)
                    <option
                        value="{{ $bookshelf->id }}"
                        @selected(old('bookshelf_id', $book?->bookshelf_id) == $bookshelf->id)
                    >
                        {{ $bookshelf->code }} - {{ $bookshelf->name }}
                    </option>
                @endforeach
            </x-select-input>
            <x-input-error :messages="$errors->get('bookshelf_id')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="publisher" value="Penerbit" />
            <x-text-input
                id="publisher"
                name="publisher"
                type="text"
                class="mt-1 block w-full"
                :value="old('publisher', $book?->publisher)"
                required
            />
            <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="city" value="Kota" />
            <x-text-input
                id="city"
                name="city"
                type="text"
                class="mt-1 block w-full"
                :value="old('city', $book?->city)"
                required
            />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="quantity" value="Kuantitas" />
            <x-text-input
                id="quantity"
                name="quantity"
                type="number"
                min="0"
                class="mt-1 block w-full"
                :value="old('quantity', $book?->quantity)"
                required
            />
            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
        </div>
    </div>

    <div class="space-y-3">
        <div>
            <x-input-label for="cover" value="Cover Buku" />
            <x-file-input
                id="cover"
                name="cover"
                class="mt-1 block w-full"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            />
            <p class="mt-2 text-sm text-gray-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
            <x-input-error :messages="$errors->get('cover')" class="mt-2" />
        </div>

        @if ($book?->cover)
            <div>
                <p class="mb-2 text-sm font-medium text-gray-700">Cover Saat Ini</p>
                <img
                    src="{{ asset($book->cover) }}"
                    alt="Cover {{ $book->title }}"
                    class="h-32 w-24 rounded-md object-cover shadow-sm"
                >
            </div>
        @endif
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ $buttonLabel }}</x-primary-button>
        <a
            href="{{ route('books.index') }}"
            class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50"
        >
            Batal
        </a>
    </div>
</form>
