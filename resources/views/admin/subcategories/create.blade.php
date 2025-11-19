@extends('admin.layouts.app')
@section('title', 'Nova Subcategorias')
@section('body')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Nova subcategoria') }}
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
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Nova subcategoria') }}
                            </h2>

                        </header>
                    <form method="post" action="{{ route('admin.subcategories.store') }}" class="mt-6 space-y-6">
                    @csrf
                    @include('admin.subcategories.partials.form')
                    </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
