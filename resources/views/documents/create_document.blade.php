@extends('layout')
@section('title', 'Create Dokumen')

@section('title_link', 'DMS /')

@section('content')
    {{-- {{ dd($publicUrl, $mime, $filename, $dokumen) }} --}}
    <!-- sidebar -->
    @include('partials.sidebar')

    <!-- content -->
    <div class="flex-1 flex flex-col">
        <!-- header -->
        @include('partials.header')

        <!-- sub header -->
        <section class="pt-6 px-6 items-center">
            <div class="bg-transparent px-4 flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Create New Document</h1>
                <form action="{{ route('dashboard.document_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div id="btn-group" class="flex justify-end gap-x-5 items-center">
                    <!-- Button Create -->
                    <div id="btn-submit">
                        <button type="submit" onclick="return confirm('Yakin ingin membuat dokumen ini ?')"
                        class="bg-blue-500 text-white font-semibold text-center rounded px-3 py-1">
                            Submit
                        </button>
                    </div>
                     <!-- Kembali -->
                    <a href="{{ route('dashboard.documents') }}" 
                    class="bg-red-500 text-white font-semibold px-3 py-1 rounded">Cancel</a>
                </div>
            </div>    
        </section>

        <!-- main -->
        <main class="px-6 relative flex-grow min-h-screen">
            <div class="bg-white shadow p-6 rounded-2xl flex flex-col-reverse gap-y-5 mb-20"> <!-- FLEX-COL REVERSED -->
                <!-- #1 information -->
                <div class="space-x-10 ">
                        <!-- #div1 -->
                        <div id="leftSide" class="w-full space-y-4">
                            <!-- Document Number -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">Document Number</label>
                                <input type="text" placeholder="Automatically generated" readonly
                                class="w-full focus:border border-blue-500 transition duration-300"> 
                            </div>

                            <!-- Document Name -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">Document Name</label>
                                <input type="text" placeholder="Automatically generated" readonly
                                class="w-full focus:border border-blue-500 transition duration-300"> 
                            </div>

                            <!-- Category -->
                            <div class="input-group space-y-1 flex flex-col">
                                <label class="font-semibold">Category</label>
                                <select name="kategori_id">
                                    <option value="1">SOP (Standard Operating Procedure)</option>
                                    <option value="2">Non-SOP (Standard Operating Procedure)</option>
                                    <option value="3">IK (Work Instruction)</option>
                                    <option value="4">LPR (Report)</option>
                                </select>
                            </div>

                            <!-- Department -->
                            <div class="input-group space-y-1 flex flex-col">
                                <label class="font-semibold">Department</label>
                                <select name="departemen_id">
                                    @foreach ($departments as $departemen)
                                        <option value="{{ $departemen->id }}">
                                            {{ $departemen->nama_departemen }} - {{ $departemen->deskripsi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Owner -->
                            @if( Auth()->user()->role_id == 1 )
                            <div class="input-group space-y-1 flex flex-col">
                                <label class="font-semibold" hidden>Owner</label>
                                <input type="text" name="owner_id" value="{{ Auth()->user()->id }}" readonly hidden>
                            </div>
                            @endif

                            @if( Auth()->user()->role_id == 2 )
                            <div class="input-group space-y-1 flex flex-col">
                                <label class="font-semibold">Owner</label>
                                <select name="owner_id">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->nama }} ({{ strtoupper($user->role->nama_role )}})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- Description -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">Description</label>
                                <textarea name="deskripsi" placeholder="Enter a description here (optional)" 
                                class="w-full focus:border border-blue-500 transition duration-300"></textarea>
                            </div>

                            <!-- Publish Date -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">Publish Date</label>
                                <input type="date" name="tanggal_terbit" required
                                class="w-full focus:border border-blue-500 transition duration-300"> 
                            </div>

                            <!-- Keywords or Tags -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">Keywords or Tags</label>
                                <input type="text" name="keyword" required 
                                placeholder="Enter keywords or tags here"
                                class="w-full focus:border border-blue-500 transition duration-300"> 
                            </div>

                            <!-- File Attachment -->
                            <div class="input-group space-y-1">
                                <label class="font-semibold">File Attachment</label>
                                <input type="file" name="file_attachment" required
                                class="w-full focus:border border-blue-500 transition duration-300"> 
                                <span class="text-sm text-gray-500">Accepted file formats: PDF, DOCX, XLSX, etc.</span>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- #2 header -->
                <div class="bg-yellow-200 text-yellow-500 font-semibold w-full text-center py-2 px-4 text-lg">
                    About Document
                </div>
            </div>
        </main>
    </div>


@endsection