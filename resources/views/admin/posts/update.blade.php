@extends('admin.layouts.app')
@section('title', 'Atualizar Artigo')
@section('body')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Atualizar artigo') }}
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
                                    {{ __('Atualizar de artigo') }}
                                </h2>

                                <div class="flex justify-end gap-4">
                                    <a href=" {{ route('admin.posts.index') }}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Artigos</a>
                                </div>
                            </div>

                        </header>
                        <form method="post" action="{{ route('admin.posts.update', $post->id) }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            @include('admin.posts.partials.form')
                        </form>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $('#category').change(function (){
                const categorySelected = $(this).val();
                const url = $(this).find(':selected').attr('data-url');
                const $subcategories = $('#subcategories');
                $subcategories.empty();
                $subcategories.append('<option value="#">Selecione uma subcategoria...</option>');
                if(categorySelected){
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dateType: 'JSON',
                        data: { category_id : categorySelected },
                        success: function(response){
                            $subcategories.empty();
                            if (response.subcategories && response.subcategories.length > 0) {
                                $subcategories.append('<option value="">Selecione uma subcategoria...</option>');
                                response.subcategories.forEach(subcategory => {
                                    $subcategories.append(`<option value="${subcategory.id}">${subcategory.name}</option>`);
                                });
                            } else {
                                $subcategories.append('<option value="">Nada encontrado</option>');
                            }
                        },
                        error: function(){
                            $subcategories.empty();
                            $subcategories.append('<option value="">Erro ao carregar subcategorias</option>');
                        }
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            window.initTinyMCE('#post');
        });

    </script>

@endpush
