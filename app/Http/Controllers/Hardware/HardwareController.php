<?php

namespace App\Http\Controllers\Hardware;

use App\Models\Hardware;
use App\Models\Departemen;

use Illuminate\Http\Request;
use App\Imports\HardwareImport;
use App\Http\Controllers\Controller;
use Exception;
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

        $kondisi_hardware = Hardware::where('kondisi')->first();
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
            'kondisi' => 'required|in:ok,rusak'
        ],[
            'file.required' => 'Please import the file!',
            'file.mimes' => 'Only excel and csv file are allowed!',
            'user_id.required' => 'Please select user!',
            'departemen_id.required' => 'Please select department!',
            'departemen_id.exists' => 'There is no department!',
            'kondisi.required' => 'Condition must be filled!',
        ]);

        $userId = $request->input('user_id');
        $departemenId = $request->input('departemen_id');
        $kondisi = $request->input('kondisi');

        Excel::import(new HardwareImport($userId, $departemenId, $kondisi), $request->file('file'));

        return back()->with('success', 'Data hardware berhasil diimport!');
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
            $query = Hardware::with(['user', 'departemen'])
                ->where('user_id', $ownerId);
        } else {
            // Admin → semua data
            $query = Hardware::with(['user', 'departemen']);
        }

        // ✅ Search
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'LIKE', "%{$search}%")
                    ->orWhere('nama_pc', 'LIKE', "%{$search}%")
                    ->orWhere('merk', 'LIKE', "%{$search}%")
                    ->orWhere('memori', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('tipe_monitor', 'LIKE', "%{$search}%")
                    ->orWhere('jenis', 'LIKE', "%{$search}%")
                    ->orWhereHas('departemen', function ($dept) use ($search) {
                        $dept->where('nama_departemen', 'LIKE', "%{$search}%");
                    });
            });
        }

        // ✅ Sorting
        $sortBy    = $request->get('sort_by', 'id');      // default
        $sortOrder = $request->get('sort_order', 'desc'); // default

        // Hanya kolom berikut yang boleh di-sort
        $allowedSorts = [
            'id',
            'ip_address',
            'nama_pc',
            'merk',
            'memori',
            'model',
            'tipe_monitor',
            'jenis'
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
                'ip_address'    => $hw->ip_address,
                'nama_pc'       => $hw->nama_pc,
                'memori'        => $hw->memori,
                'model'         => $hw->model,
                'merk'          => $hw->merk,
                'tipe_monitor'  => $hw->tipe_monitor,
                'jenis'         => $hw->jenis,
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
}
