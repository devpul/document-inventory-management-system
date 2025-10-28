@extends('layout')
@section('title', 'Hardware Inventory / Edit Hardware')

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
                <h1 class="text-2xl font-semibold">Edit Hardware</h1>
                
                <div id="btn-group" class="flex justify-end gap-x-5 items-center">
                    <form action="{{ route('dashboard.update_hardware', $hardware->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="bg-yellow-500 text-black font-semibold px-5 py-2 rounded">Save Changes</button>
                    <a href="{{ route('dashboard.index_hardwares') }}" 
                    class="bg-red-500 text-white font-semibold px-5 py-2 rounded">Cancel</a>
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
                            <select name="user_id" class="w-full">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected($user->id == $hardware->user_id)>
                                        {{ $user->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Department -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Department</label>
                            <select name="departemen_id" class="w-full">
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" @selected($dept->id == $hardware->departemen_id)>
                                        {{ $dept->deskripsi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hardware -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Hardware</label>
                            <select name="device_type" class="w-full">
                                @foreach ($devices as $device)
                                    <option value="{{ $device }}" @selected($device == $hardware->device_type)>
                                        {{ ucfirst($device)}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Status -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Status</label>
                            <select name="status" class="w-full">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($status == $hardware->status)>
                                        {{ ucfirst($status) }}
                                    </option> 
                                @endforeach 
                            </select>
                        </div>
                        <!-- Brand -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Brand</label>
                            <input type="text" name="brand" value="{{ $hardware->brand ?? null }}" 
                            class="w-full"> 
                        </div>
                        <!-- Model -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Model</label>
                            <input type="text" name="model" value="{{ $hardware->model ?? null }}" 
                            class="w-full"> 
                        </div>
                        <!-- Serial Number -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Serial Number</label>
                            <input type="text" name="serial_number" value="{{ $hardware->serial_number ?? null }}" 
                            class="w-full"> 
                        </div>
                        <!-- Purchase Date -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Purchase Date</label>
                            <input type="date" name="purchase_date" value="{{ $hardware->purchase_date ?? null }}" 
                            class="w-full"> 
                        </div>
                        <!-- Waranty Expire -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Warranty Expiry</label>
                            <input type="date" name="waranty_expiry" value="{{ $hardware->waranty_expiry ?? null }}" 
                            class="w-full"> 
                        </div>
                        
                       
                    </div>

                    <!-- #div2 -->
                    <div id="rightSide" class="w-[50%] flex flex-col">
                        <div id="input-right-upper-group" class="space-y-4">
                             <!-- Condition -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Condition</label>
                                <select name="condition" class="w-full">
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition }}" @selected($condition == $hardware->condition)>
                                            {{ ucfirst($condition) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- CPU -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">CPU</label>
                                <input type="text" name="cpu" value="{{ $hardware->hardware_spec->cpu ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- Memory -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Memory</label>
                                <input type="text" name="memory" value="{{ $hardware->hardware_spec->memory ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- Storage -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Storage</label>
                                <input type="text" name="storage" value="{{ $hardware->hardware_spec->storage ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- OS Version -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">OS Version</label>
                                <input type="text" name="os_version" value="{{ $hardware->hardware_spec->os_version ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- GPU -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">GPU</label>
                                <input type="text" name="gpu" value="{{ $hardware->hardware_spec->gpu ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- IP Address -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">IP Address</label>
                                <input type="text" name="ip_address" value="{{ $hardware->hardware_spec->ip_address ?? null }}" 
                                class="w-full"> 
                            </div>
                            <!-- MAC Address -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">MAC Address</label>
                                <input type="text" name="mac_address" value="{{ $hardware->hardware_spec->mac_address ?? null }}" 
                                class="w-full"> 
                            </div>
                            
                        </form>
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- footer -->
            @include('partials.footer')
        </main>
    </div>
@endsection