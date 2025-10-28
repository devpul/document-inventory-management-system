@extends('layout')
@section('title', 'Hardware Inventory / Detail Hardware')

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
                <h1 class="text-2xl font-semibold">Detail Hardware</h1>
                <div id="btn-group" class="flex justify-end gap-x-5 w-[50%] items-center">
                    <!-- Kembali -->
                    <a href="{{ route('dashboard.index_hardwares') }}" 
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
                        <!-- Owner -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Owner</label>
                            <input type="text" value="{{ $hardware->user->nama ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Department -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Department</label>
                            <input type="text" value="{{ $hardware->departemen->deskripsi ?? null }}" readonly 
                            class="w-full"> 
                        </div>

                        <!-- Hardware -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Hardware</label>
                            <input type="text" value="{{ ucfirst($hardware->device_type) ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Brand -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Brand</label>
                            <input type="text" value="{{ $hardware->brand ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Model -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Model</label>
                            <input type="text" value="{{ $hardware->model ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Serial Number -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Serial Number</label>
                            <input type="text" value="{{ $hardware->serial_number ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Purchase Date -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Purchase Date</label>
                            <input type="text" value="{{ $hardware->purchase_date ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Waranty Expire -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Warranty Expire</label>
                            <input type="text" value="{{ $hardware->waranty_expiry ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Status -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Status</label>
                            <input type="text" value="{{ ucfirst($hardware->status) ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                        <!-- Condition -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Condition</label>
                            <input type="text" value="{{ ucfirst($hardware->condition) ?? null }}" readonly 
                            class="w-full"> 
                        </div>
                    </div>

                    <!-- #div2 -->
                    <div id="rightSide" class="w-[50%] flex flex-col">
                        <div id="input-right-upper-group" class="space-y-4">
                            <!-- CPU -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">CPU</label>
                                <input type="text" value="{{ $hardware->hardware_spec->cpu ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- Memory -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Memory</label>
                                <input type="text" value="{{ $hardware->hardware_spec->memory ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- Storage -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Storage</label>
                                <input type="text" value="{{ $hardware->hardware_spec->storage ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- OS Version -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">OS Version</label>
                                <input type="text" value="{{ $hardware->hardware_spec->os_version ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- GPU -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">GPU</label>
                                <input type="text" value="{{ $hardware->hardware_spec->gpu ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- IP Address -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">IP Address</label>
                                <input type="text" value="{{ $hardware->hardware_spec->ip_address ?? null }}" readonly 
                                class="w-full"> 
                            </div>
                            <!-- MAC Address -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">MAC Address</label>
                                <input type="text" value="{{ $hardware->hardware_spec->mac_address ?? null }}" readonly 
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