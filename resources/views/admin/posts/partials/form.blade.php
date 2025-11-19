
        <div>
            <x-input-label for="title" :value="__('Título')" />
            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="$post->title ?? old('title')" autocomplete="Título do artigo" />
            <x-input-error class="mt-2" :messages="$errors->get('title')" />
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200" for="image">Imagem</label>
            <input class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400"
                   name="image" id="image" type="file">
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-300" id="file_input_help">PNG, JPG or GIF.</p>
            <x-input-error class="mt-2" :messages="$errors->get('image')" />
        </div>
        <div>
            <x-input-label for="desc_image" :value="__('Descrição da capa')" />
            <x-text-input id="desc_image" name="image_description" type="text" class="mt-1 block w-full" :value="$post->image_description ?? old('image_description')" autocomplete="Descrição da capa" />
            <x-input-error class="mt-2" :messages="$errors->get('image_description')" />
        </div>
        <div>
            <x-input-label for="author" :value="__('Autor')" />
            <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="$post->author ?? old('author')" autocomplete="Autor de fora" />
            <x-input-error class="mt-2" :messages="$errors->get('author')" />
        </div>
        <div class="grid grid-cols-4 gap-4">
            <div>
                <x-input-label for="category" :value="__('Categories')" />
                <select id="category" name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option selected>Selecione uma categoria...</option>
                    @php if($categories): foreach ($categories as $category): @endphp
                            <option {{ (!empty($post)) ? $post->category_id == $category->id ? "selected=selected" : '' : '' }} data-url="{{ route('admin.get-subcategories', $category->id) }}" value="{{ $category->id }}">{{ $category->name }}</option>
                    @php  endforeach;  endif; @endphp
                </select>
            </div>

            <div>
                <x-input-label for="subcategories" :value="__('Subcategorias')" />
                <select id="subcategories" name="subcategory_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option selected>Selecione uma categoria...</option>
                    @if(!empty($subcategory)):
                            <option {{ (!empty($post)) ? $post->subcategory_id == $subcategory->id ? "selected=selected" : '' : '' }} value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                    @endif
                </select>
            </div>

            <div>
                <x-input-label for="user" :value="__('Usuário')" />
                <select id="user" name="user_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option selected>Selecione um autor...</option>
                    @php if($users): foreach ($users as $user):
                    @endphp

                    <option {{ $user->id == auth()->user()->id ? "selected=selected" : '' }} value="{{ $user->id }}">{{ $user->name }}</option>
                    @php endforeach; endif; @endphp
                </select>
            </div>

            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option {{ !empty($post->status) && $post->status === 1  ? "selected=selected" : '' }} value="1">Ativo</option>
                    <option {{ !empty($post->status) && $post->status === 2  ? "selected=selected" : '' }} value="2">Inativo</option>
                </select>
            </div>
        </div>

        <div>
            <x-input-label for="post" :value="__('Descrição')" />
            <textarea id="editor" name="description" row="5" class="w-full tinymce" >{{ $post->description ?? old('description') }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('description')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Salvar') }}</x-primary-button>
        </div>

