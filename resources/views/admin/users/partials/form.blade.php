<div>
    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200" for="image">Imagem</label>
    <input class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400"
           name="image" id="image" type="file">
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-300" id="file_input_help">PNG, JPG or GIF.</p>
    <x-input-error class="mt-2" :messages="$errors->get('image')" />
</div>
<div>
    <x-input-label for="name" :value="__('Nome')" />
    <x-text-input id="id" name="id" type="hidden" :value="$user->id ?? null " required autofocus autocomplete="name" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name ?? null )" required autofocus autocomplete="name" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="email" :value="__('Email')" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email ?? null)" required  />
    <x-input-error class="mt-2" :messages="$errors->get('email')" />
</div>
<div class="grid grid-cols-3 gap-3">
    <div>
        <x-input-label for="password" :value="__('Senha')" />
        <x-text-input id="password" name="password" type="text" class="mt-1 block w-full" :value="old('password')" />
        <x-input-error class="mt-2" :messages="$errors->get('password')" />
    </div>

    <div>
        <x-input-label for="is_admin" :value="__('É Admin?')" />
        <select id="is_admin" name="is_admin" class="mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @if(!empty($user->is_admin) == 1)
                <option selected="selected" value="1">Admin</option>
                <option value="0">Usuário</option>
            @else
                <option value="1">Admin</option>
                <option selected="selected" value="0">Usuário</option>
            @endif
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('is_admin')" />
    </div>

    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @if(!empty($user->status) == 'S')
                <option selected="selected" value="S">Ativo</option>
                <option value="N">Inativo</option>
            @else
                <option value="S">Ativo</option>
                <option selected="selected" value="N">Inativo</option>
            @endif
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div>
<div class="grid grid-cols-3 gap-3">
    <div>
        <x-input-label for="instagram" :value="__('Instagram')" />
        <x-text-input id="instagram" name="instagram" type="text" class="mt-1 block w-full" :value="old('instagram', $user->instagram ?? null)" />
        <x-input-error class="mt-2" :messages="$errors->get('instagram')" />
    </div>

    <div>
        <x-input-label for="facebook" :value="__('Facebook')" />
        <x-text-input id="facebook" name="facebook" type="text" class="mt-1 block w-full" :value="old('facebook', $user->facebook ?? null)" />
        <x-input-error class="mt-2" :messages="$errors->get('instagram')" />
    </div>

    <div>
        <x-input-label for="youtube" :value="__('Youtube')" />
        <x-text-input id="youtube" name="youtube" type="text" class="mt-1 block w-full" :value="old('youtube', $user->youtube ?? null)" />
        <x-input-error class="mt-2" :messages="$errors->get('youtube')" />
    </div>
</div>

<div>
    <x-input-label for="about_me" :value="__('Sobre mim')" />
    <textarea id="about_me" name="about_me" rows="3" class="mt-1 block w-full text-md text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-200 focus:outline-none dark:bg-gray-900 dark:border-gray-600 dark:placeholder-gray-400">{{ old('about_me', $user->about_me ?? null) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('about_me')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Salvar') }}</x-primary-button>
</div>
