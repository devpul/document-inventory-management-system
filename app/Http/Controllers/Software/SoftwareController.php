<?php

namespace App\Http\Controllers\Software;

use App\Models\Users;
use App\Models\Software;
use App\Models\Departemen;
use Illuminate\Http\Request;
use App\Imports\SoftwareImport;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SoftwareController extends Controller
{
    public function index()
    {   
        $userId = Auth::user()->id;
        $userRole = Auth::user()->role_id;

        if($userRole == 1){
            $users = Users::where('id', '=', $userId);   
        }else{
            $users = Users::distinct()->get();
        }

        return view('softwares.list_softwares', compact('users'));
    }

    public function search(Request $request)
    {
        $ownerId = auth()->id();

        if (auth()->user()->role_id == 1) {
            $query = Software::with(['user', 'license'])
                ->where('user_id', $ownerId);
        } else {
            $query = Software::with(['user', 'license']);
        }
        
        // ✅ Search
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('software_name', 'LIKE', "%{$search}%")
                    ->orWhere('owner', 'LIKE', "%{$search}%")
                    ->orWhere('vendor_name', 'LIKE', "%{$search}%")
                    ->orWhere('category', 'LIKE', "%{$search}%")
                    ->orWhere('license_type', 'LIKE', "%{$search}%")
                    ->orWhere('edition', 'LIKE', "%{$search}%")
                    ->orWhere('version', 'LIKE', "%{$search}%")
                    ->orWhere('platform', 'LIKE', "%{$search}%");
            });
        }

        // ✅ Sorting
        $sortBy    = $request->get('sort_by', 'id');      // default
        $sortOrder = $request->get('sort_order', 'desc'); // default

        // Hanya kolom berikut yang boleh di-sort
        $allowedSorts = [
            'id',
            'owner',
            'software_name',
            'vendor_name',
            'category',
            'license_type',
            'edition',
            'version',
            'platform'
        ];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('id', 'desc'); // fallback
        }

        // ✅ Pagination
        $softwares = $query->paginate(8);

        // ✅ Transform data untuk frontend
        $softwares->getCollection()->transform(function ($sw) {
            return [
                'id'                => $sw->id,
                'software_name'     => $sw->software_name,
                'owner'             => $sw->owner,
                'vendor_name'       => $sw->vendor_name,
                'license_type'      => $sw->license_type,
                'edition'           => $sw->edition,
                'category'          => $sw->category,
                'version'           => $sw->version,
                'platform'          => $sw->platform,
                'user'              => $sw->user ? [
                                        'nama' => $sw->user->nama
                                    ] : null,
            ];
        });

        return response()->json($softwares);
    }


    public function detail($id)
    {
        $software = Software::with('user','departemen', 'license')
                            ->where('id' , '=', $id)
                            ->first();

        return view('softwares.detail_software', compact('software'));
    }

    public function edit($id)
    {
        $departments = Departemen::get();

        $users = Users::distinct()->get();

        $software = Software::with('user','departemen', 'license')
                            ->where('id' , '=', $id)
                            ->first();

        return view('softwares.edit_software', compact('software', 'departments', 'users'));
    }

    public function update(Request $request, $id)
    {
        $software = Software::with( 'license')->find($id);
        
        $validated = $request->validate([
            // table software
            'user_id' => 'nullable|string|exists:users,id',
            'departemen_id' => 'nullable|string|exists:departemen,id',
            'software_name' => 'nullable|string',
            'vendor_name' => 'nullable|string',
            'category' => 'nullable',
            'license_type' => 'nullable|in:perpetual,subscription',
            'edition' => 'nullable',
            'version' => 'nullable',
            'platform' => 'nullable|in:desktop,cloud',

            // table license_registration
            'software_id' => 'nullable|exists:license,id',
            'license_key' => 'nullable',
            'qty_purchased' => 'nullable|numeric',
            'qty_assigned' => 'nullable|numeric',
            'start_date' => 'nullable',
            'expire_date' => 'nullable',
            'cost' => 'nullable|numeric',
            'status' => 'nullable|in:active,inactive',
        ]);

        try{
            $software->update($request->only(
            [
                    'user_id' => 'user_id',
                    'departemen_id' => 'departemen_id',
                    'software_name' => 'software_name',
                    'vendor_name' => 'vendor_name',
                    'category' => 'category',
                    'license_type' => 'license_type',
                    'edition' => 'edition',
                    'version' => 'version',
                    'platform' => 'platform',
                ]
            ));

            $software->license->update($request->only(
            [
                    'software_id' => 'software_id',
                    'license_key' => 'license_key',
                    'qty_purchased' => 'qty_purchased',
                    'qty_assigned' => 'qty_assigned',
                    'start_date' => 'start_date',
                    'expire_date' => 'expire_date',
                    'cost' => 'cost',
                    'status' => 'status',
                ]
            )); 
            
            return redirect()->route('dashboard.index_softwares')->with('success_edit', 'Data has been updated successfully!');
        }catch(\Exception $e){
             return redirect()->route('dashboard.index_softwares')->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $software = Software::find($id);

        try{
            $software->delete();
            return redirect()->route('dashboard.index_softwares')->with('success', 'Data has been deleted successfully!');
        }catch(\Exception $e){
            return redirect()->route('dashboard.index_softwares')->with('error', $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'file' => 'required|mimes:xlsx,xls,csv',
        ], [
            'user_id.required' => 'User must be filled',
            'file.required' => 'Please import the file!',
            'file.mimes' => 'Only Excel and CSV files are allowed!',
        ]);

        try {
            $userId = $request->input('user_id');

            Excel::import(new SoftwareImport($userId), $request->file('file'));

            return redirect()
                ->back()
                ->with('success', 'Data software berhasil diimport!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            return response()->json($e->getMessage());
        } catch (\Exception $e) {
            return response()->json($e->getMessage());
        }
    }


    // public function import(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls,csv',
    //         'user_id' => 'required|exists:users,id',
    //         'departemen_id' => 'required|exists:departemen,id',
    //     ], [
    //         'file.required' => 'Please import the file!',
    //         'file.mimes' => 'Only Excel and CSV files are allowed!',
    //         'user_id.required' => 'Please select user!',
    //     ]);

    //     try {
    //         $userId = $request->input('user_id');
    //         $departemenId = $request->input('departemen_id');

    //         Excel::import(new SoftwareImport($userId, $departemenId), $request->file('file'));

    //         return redirect()
    //             ->back()
    //             ->with('success', 'Data software berhasil diimport!');
    //     } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
    //         return response()->json($e->getMessage());
    //     } catch (\Exception $e) {
    //         return response()->json($e->getMessage());
    //     }
    // }
}
