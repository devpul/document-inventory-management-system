<?php

namespace App\Http\Controllers\Hardware;

use Exception;
use App\Models\Users;

use App\Models\Hardware;
use App\Models\Departemen;
use Illuminate\Http\Request;
use App\Imports\HardwareImport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Maatwebsite\Excel\Facades\Excel;

class HardwareController extends Controller
{
    public function index()
    {
        // user
        if(Auth()->user()->role_id == 1){
            $hardwares = Hardware::where('user_id', '=', Auth()->user()->id)->get();
        }
        // admin
        if(Auth()->user()->role_id == 2){
            $hardwares = Hardware::with('user', 'departemen')->get();
        }

        return view('hardwares.hardwares', compact('hardwares'));
    }
    
    private function formCreateAndImport(Request $request)
    {
       // user
        if(Auth()->user()->role_id == 1){
            $users = Auth()->user();
        }
        // admin
        if(Auth()->user()->role_id == 2){
            $users = User::get();
        }

        $kondisi_hardware = Hardware::where('condition')->first();
        $departemens = Departemen::get();

        return compact('users', 'departemens', 'kondisi_hardware');
    }  

    public function create()
    {
        extract($this->formCreateAndImport(request()));
        return view('hardwares.create_hardware',compact('users', 'departemens', 'kondisi_hardware'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'user_id' => 'required|exists:users,id',
            'departemen_id' => 'required|exists:departemen,id',
        ], [
            'file.required' => 'Please import the file!',
            'file.mimes' => 'Only Excel and CSV files are allowed!',
            'user_id.required' => 'Please select user!',
            'departemen_id.required' => 'Please select department!',
            'departemen_id.exists' => 'There is no department!',
        ]);

        try {
            $userId = $request->input('user_id');
            $departemenId = $request->input('departemen_id');

            Excel::import(new HardwareImport($userId, $departemenId), $request->file('file'));

            return redirect()
            ->back()
            ->with('success', 'Data hardware berhasil diimport!');
    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
        // Tangkap error validasi Excel
        return redirect()->back()->with('error', 'Validasi gagal: ' . $e->getMessage());
    } catch (\Exception $e) {
        // Tangkap error umum (seperti device_type tidak valid)
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
    }


    public function manualCreate()
    {
        extract($this->formCreateAndImport(request()));
        return view('hardwares.manual_create_hardware',compact('users', 'departemens', 'kondisi_hardware'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required',
            'departemen_id' => 'required',
            'ip_address' => 'required|ip',
            'nama_pc' => 'required|min:3',
            'memori' => 'nullable',
            'model' => 'nullable',
            'merk' => 'nullable',
            'kondisi' => 'required|in:ok,rusak',
            'tipe_monitor' => 'nullable',
            'jenis' => 'required|in:pc,laptop',
        ],[
            'user_id.required' => 'The Owner field is required.',
            'departemen_id.required' => 'The Department field is required.',
            'ip_address.required' => 'The Ip Address field is required.',
            'ip_address.ip' => 'The Ip Address field must be a valid IP Address.',
            'nama_pc.required' => 'The PC Name field is required.',
            'nama_pc.min' => 'The Device Name must be at least 3 characters',
            'kondisi.required' => 'The status field is required.',
            'kondisi.in' => "The status field can only be filled with 'GOOD' or 'BROKEN'.",
            'jenis.in' => "The Device field can only be filled with 'PC' or 'LAPTOP."
        ]);

        try{
            $hardware = Hardware::create([
                'user_id' => $validatedData['user_id'],
                'departemen_id' => $validatedData['departemen_id'],
                'ip_address' => $validatedData['ip_address'],
                'nama_pc' => $validatedData['nama_pc'],
                'memori' => $validatedData['memori'],
                'model' => $validatedData['model'],
                'merk' => $validatedData['merk'],
                'kondisi' => $validatedData['kondisi'],
                'tipe_monitor' => $validatedData['tipe_monitor'],
                'jenis' => $validatedData['jenis'],
            ]);

            return redirect()->route('dashboard.index_hardwares')->with('success', 'Hardware has been successfully added.');
        }catch(Exception $e){
            // return redirect()->route('dashboard.index_hardwares')->with('failed ' , 'Something went wrong :(');
            return response()->json($e->getMessage());
        }
    }


    public function search(Request $request)
    {
        $ownerId = auth()->id();

        // ✅ Filter data sesuai role
        if (auth()->user()->role_id == 1) {
            // User biasa → hanya datanya sendiri
            $query = Hardware::with(['user', 'departemen', 'hardware_spec'])
                ->where('user_id', $ownerId);
        } else {
            // Admin → semua data
            $query = Hardware::with(['user', 'departemen', 'hardware_spec']);
        }

        // ✅ Search
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('device_type', 'LIKE', "%{$search}%")
                    ->orWhere('brand', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%")
                    ->orWhere('purchase_date', 'LIKE', "%{$search}%")
                    ->orWhere('waranty_expiry', 'LIKE', "%{$search}%")
                    ->orWhereHas('departemen', function ($dept) use ($search) {
                        $dept->where('nama_departemen', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($usr) use ($search) {
                        $usr->where('nama', 'LIKE', "%{$search}%");
                    });
            });
        }

        // ✅ Sorting
        $sortBy    = $request->get('sort_by', 'id');      // default
        $sortOrder = $request->get('sort_order', 'desc'); // default

        // Hanya kolom berikut yang boleh di-sort
        $allowedSorts = [
            'id',
            'device_type',
            'brand',
            'model',
            'serial_number',
            'purchase_date',
            'waranty_expiry',
        ];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('id', 'desc'); // fallback
        }

        // ✅ Pagination
        $hardwares = $query->paginate(8);

        // ✅ Transform data untuk frontend
        $hardwares->getCollection()->transform(function ($hw) {
            return [
                'id'            => $hw->id,
                'device_type'       => $hw->device_type,
                'brand'        => $hw->brand,
                'model'         => $hw->model,
                'serial_number'          => $hw->serial_number,
                'purchase_date'  => $hw->purchase_date,
                'waranty_expiry'         => $hw->waranty_expiry,
                'status'         => $hw->status,
                'condition'         => $hw->condition,
                'user'          => $hw->user ? [
                                        'nama' => $hw->user->nama
                                    ] : null,
                'departemen'    => $hw->departemen ? [
                                        'nama_departemen' => $hw->departemen->nama_departemen
                                    ] : null,
            ];
        });

        return response()->json($hardwares);
    }


    public function detail($id)
    {
        $hardware = Hardware::with('user','departemen', 'hardware_spec')
                            ->where('id' , '=', $id)
                            ->first();

        return view('hardwares.detail_hardware', compact('hardware'));
    }

    public function edit($id)
    {
        $departments = Departemen::get();

        $users = Users::distinct()->get();

        $hardware = Hardware::with('user','departemen', 'hardware_spec')
                            ->where('id' , '=', $id)
                            ->first();

        // Ambil enum dari kolom 'device_type'
        $deviceEnum = DB::select("SHOW COLUMNS FROM hardware WHERE Field = 'device_type'");
        preg_match('/enum\((.*)\)/', $deviceEnum[0]->Type, $matchesStatus);
        $devices = str_getcsv($matchesStatus[1], ',', "'");
        
        // Ambil enum dari kolom 'status'
        $statusEnum = DB::select("SHOW COLUMNS FROM hardware WHERE Field = 'status'");
        preg_match('/enum\((.*)\)/', $statusEnum[0]->Type, $matchesStatus);
        $statuses = str_getcsv($matchesStatus[1], ',', "'");

        // Ambil enum dari kolom 'condition'
        $conditionEnum = DB::select("SHOW COLUMNS FROM hardware WHERE Field = 'condition'");
        preg_match('/enum\((.*)\)/', $conditionEnum[0]->Type, $matchesCondition);
        $conditions = str_getcsv($matchesCondition[1], ',', "'");

        return view('hardwares.edit_hardware', compact('hardware', 'departments', 'users', 'statuses', 'conditions', 'devices'));
    }


     public function update(Request $request, $id)
    {
        $hardware = Hardware::with( 'hardware_spec')->find($id);
        
        $validated = $request->validate([
            // table hardware
            'user_id' => 'nullable|string|exists:users,id',
            'departemen_id' => 'nullable|string|exists:departemen,id',
            'device_type' => 'nullable|in:laptop,pc,printer,server,mouse,keyboard',
            'brand' => 'nullable|string',
            'model' => 'nullable',
            'serial_number' => 'nullable',
            'purchase_date' => 'nullable',
            'waranty_expiry' => 'nullable',
            'status' => 'nullable|in:active,repair,spare',
            'condition' => 'nullable',

            // table hardware_spec
            'cpu' => 'nullable',
            'memory' => 'nullable|string',
            'storage' => 'nullable|string',
            'os_version' => 'nullable|string',
            'gpu' => 'nullable|string',
            'ip_address' => 'nullable',
            'mac_address' => 'nullable',
        ]);

        try{
            $hardware->update($request->only(
            [
                    'user_id' => 'user_id',
                    'departemen_id' => 'departemen_id',
                    'device_type' => 'device_type',
                    'brand' => 'brand',
                    'model' => 'model',
                    'serial_number' => 'serial_number',
                    'purchase_date' => 'purchase_date',
                    'waranty_expiry' => 'waranty_expiry',
                    'status' => 'status',
                    'condition' => 'condition',
                ]
            ));

            $hardware->hardware_spec->update($request->only(
            [
                    'cpu' => 'cpu',
                    'memory' => 'memory',
                    'storage' => 'storage',
                    'os_version' => 'os_version',
                    'gpu' => 'gpu',
                    'ip_address' => 'ip_address',
                    'mac_address' => 'mac_address',
                ]
            )); 
            
            return redirect()->route('dashboard.index_hardwares')->with('success_edit', 'Data has been updated successfully!');
        }catch(\Exception $e){
            //  return redirect()->route('dashboard.index_hardwares')->with('error', $e->getMessage());
            return response()->json($e->getMessage());
        }
    }


    public function destroy($id)
    {
        $software = Hardware::find($id);

        try{
            $software->delete();
            return redirect()->route('dashboard.index_hardwares')->with('success', 'Data has been deleted successfully!');
        }catch(\Exception $e){
            return redirect()->route('dashboard.index_hardwares')->with('error', $e->getMessage());
        }
    }
}
