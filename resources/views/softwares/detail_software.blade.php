@extends('layout')
@section('title', 'Software Inventory / Detail Software')

@section('content')
    {{-- {{ dd($publicUrl, $mime, $filename, $dokumen) }} --}}
    <!-- sidebar -->
    @include('partials.sidebar_hardware')

    <!-- content -->
    <div class="flex-1 flex flex-col">
        <!-- header -->
        @include('partials.header')

        <!-- sub header -->
        <section class="pt-6 px-6 items-center">
            <div class="bg-transparent px-4 flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Detail Software</h1>
                <div id="btn-group" class="flex justify-end gap-x-5 w-[50%] items-center">
                    <!-- Kembali -->
                    <a href="{{ route('dashboard.index_softwares') }}" 
                    class="bg-red-500 text-white font-semibold px-3 py-1 rounded">Back</a>
                </div>
            </div>    
        </section>

        <!-- main -->
        <main class="px-6 relative min-h-screen">
            <div class="bg-white shadow-2xl shadow-indigo-100  p-6 rounded-2xl flex flex-col-reverse gap-y-5 mb-20">
                <!-- information -->
                <div class="flex justify-between space-x-10">
                    <!-- #div1 -->
                    <div id="leftSide" class="w-[50%] space-y-4">
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Software Name</label>
                            <input type="text" value="{{ $software->software_name ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Owner</label>
                            <input type="text" name="owner" value="{{ $software->owner ?? null }}" 
                            class="w-full">
                        </div>
                         <!-- FILLABLE -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Vendor Name</label>
                            <input type="text" value="{{ $software->vendor_name }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- FILLABLE -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Quantity Purchased</label>
                            <input type="text" value="{{ $software->license->qty_purchased }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Quantity Assigned</label>
                            <input type="text" value="{{ $software->license->qty_assigned }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">License Key</label>
                            <input type="text" value="{{ $software->license->license_key }}" readonly 
                            class="w-full"> 
                        </div>
                        <div class="input-group space-y-2">
                            <label class="font-semibold">start_date</label>
                            <input type="text" value="{{ $software->license->start_date }}" readonly 
                            class="w-full"> 
                        </div>
                        
                        
                    </div>

                    <!-- #div2 -->
                    <div id="rightSide" class="w-[50%] flex flex-col">
                        <div id="input-right-upper-group" class="space-y-4">
                            <div class="input-group space-y-2">
                                <label class="font-semibold">expire_date</label>
                                <input type="text" value="{{ $software->license->expire_date }}" readonly 
                                class="w-full"> 
                            </div>
                            <div class="input-group space-y-2">
                                <label class="font-semibold">cost</label>
                                <input type="text" value="{{ $software->license->cost }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">status</label>
                                <input type="text" value="{{ $software->license->status }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">edition</label>
                                <input type="text" value="{{ $software->edition }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">version</label>
                                <input type="text" value="{{ $software->version }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">category</label>
                                <input type="text" value="{{ $software->category }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">platform</label>
                                <input type="text" value="{{ $software->platform }}" readonly 
                                class="w-full"> 
                            </div>
                        </div>
                    
                    </div>
                </div>
                
            </div>

            <!-- footer -->
            @include('partials.footer')
        </main>
    </div>
@endsection