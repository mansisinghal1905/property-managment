<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class ChequeController extends Controller
{

    public function index()
    {
        // if (\Auth::user()->can('manage cheque') ) {
            $cheques = Tenant::where('parent_id', \Auth::user()->id)->get();
            return view('cheque.index', compact('cheques'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function chequeStatus(Request $request)
    {
        $cheques = Tenant::find($request->unit);

        if ($cheques) {
            $cheques->status = $request->status;
            $cheques->save();

            return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
        }
        return response()->json(['success' => false, 'message' => 'Unit not found!']);
    }




}
