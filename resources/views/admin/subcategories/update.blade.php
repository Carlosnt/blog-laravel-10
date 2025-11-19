@extends('admin.layouts.app')
@section('title', 'Atualizar Subcategoria')
@section('body')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Atualizar subcategoria') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('fail'))
                <div class="alert alert-danger">
                    {{ session('fail')}}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border border-green-500 text-green-700 dark:border-green-500 dark:bg-gray-900 dark:text-green-500 p-4 my-4 rounded" role="alert">
                    {{ session('success')}}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="p-4 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="w-full">
                    <section>
                        <header class="mb-6">
                            <div class="grid grid-cols-2 md:grid-cols-2 gap-2">
                                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ __('Atualizar de subcategoria') }}
                                </h2>

                                <div class="flex justify-end gap-4">
                                    <a href=" {{ route('admin.subcategories.index') }}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Categorias</a>
                                </div>
                            </div>

                        </header>
                        <form method="post" action="{{ route('admin.subcategories.update', $subcategory->id) }}" class="mt-6 space-y-6">
                            @csrf
                            @method('PUT')
                            @include('admin.subcategories.partials.form')
                        </form>
                </div>
            </div>
        </div>
    </div>
@endsection
