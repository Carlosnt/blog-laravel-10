
        <div>
            <x-input-label for="name" :value="__('Nome')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="$subcategory->name ?? old('name')" required autofocus autocomplete="name" />
            <x-text-input name="id" type="hidden"  :value="$subcategory->id ?? ''" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <label for="countries" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Categorias</label>
        <select id="countries" name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            <option selected>Selecione uma categoria...</option>
            @php if($categories): foreach ($categories as $cat):
             $subcat = $subcategory->category_id ?? '';
            @endphp

            <option {{ $cat->id == $subcat ? "selected=selected" : '' }} value="{{ $cat->id }}">{{ $cat->name }}</option>
            @php endforeach; endif; @endphp
        </select>

        <div>
            <x-input-label for="description" :value="__('Descrição')" />
            <textarea id="description" name="description" row="5" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" >{{ $subcategory->description ?? old('description') }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('description')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Salvar') }}</x-primary-button>
        </div>
