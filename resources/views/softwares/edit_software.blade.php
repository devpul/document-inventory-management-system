@extends('layout')
@section('title', 'Software Inventory / Edit Software')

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
                <h1 class="text-2xl font-semibold">Edit Software</h1>
     
                <form action="{{ route('dashboard.update_software', $software->id) }}" method="POST">
                        @method('PUT')
                        @csrf
                <div id="btn-group" class="flex justify-end gap-x-5 items-center">
                    <!-- Kembali -->
                        <button class="bg-blue-500 text-white font-semibold px-5 py-2 rounded" type="submit">Update</button>
                        <a href="{{ route('dashboard.index_softwares') }}" 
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
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Software Name</label>
                            <input type="text" name="software_name" value="{{ $software->software_name ?? null }}" 
                            class="w-full"> 
                        </div>
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Owner</label>
                            <input type="text" name="owner" value="{{ $software->owner ?? null }}" 
                            class="w-full">
                        </div>


                         <!-- FILLABLE -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Vendor Name</label>
                            <input type="text" name="vendor_name" value="{{ $software->vendor_name }}" 
                            class="w-full"> 
                        </div>
                        <!-- FILLABLE -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Quantity Purchased</label>
                            <input type="number" min="0" name="qty_purchased" value="{{ $software->license->qty_purchased }}" 
                            class="w-full"> 
                        </div>
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Quantity Assigned</label>
                            <input type="number" min="0" name="qty_assigned" value="{{ $software->license->qty_assigned }}" 
                            class="w-full"> 
                        </div>
                        <!-- -->
                        <div class="input-group space-y-2">
                            <label class="font-semibold">License Key</label>
                            <input type="text" name="license_key" value="{{ $software->license->license_key }}" 
                            class="w-full"> 
                        </div>
                        <div class="input-group space-y-2">
                            <label class="font-semibold">Start date</label>
                            <input type="date" name="start_date" value="{{ $software->license->start_date }}" 
                            class="w-full"> 
                        </div>
                        
                        
                    </div>

                    <!-- #div2 -->
                    <div id="rightSide" class="w-[50%] flex flex-col">
                        <div id="input-right-upper-group" class="space-y-4">
                            <div class="input-group space-y-2">
                                <label class="font-semibold">License Type</label>
                                <select name="license_type" class="w-full">
                                    <option value="perpetual" @selected('perpetual' == $software->license_type)>Perpetual</option>
                                    <option value="subscription" @selected('subscription' == $software->license_type)>Subscription</option>
                                </select>
                            </div>
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Expire Date</label>
                                <input type="date" name="expire_date" value="{{ $software->license->expire_date }}" 
                                class="w-full"> 
                            </div>
                            <div class="input-group space-y-2">
                                <label class="font-semibold">cost</label>
                                <input type="number" name="cost" min="0" value="{{ $software->license->cost }}" 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Status</label>
                                <select name="status" class="w-full">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Edition</label>
                                <input type="text" name="edition" value="{{ $software->edition }}" 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Version</label>
                                <input type="text" name="version" value="{{ $software->version }}" 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">Category</label>
                                <input type="text" name="category" value="{{ $software->category }}" 
                                class="w-full"> 
                            </div>
                            <!-- -->
                            <div class="input-group space-y-2">
                                <label class="font-semibold">platform</label>
                                <select name="platform" class="w-full">
                                    <option value="desktop" @selected('desktop' == $software->platform)>Desktop</option>
                                    <option value="cloud" @selected('cloud' == $software->platform)>Cloud</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
                
            </div>

            <!-- footer -->
            @include('partials.footer')
        </main>
    </div>
@endsection