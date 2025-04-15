<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Mail;
use App\Mail\BulkEmail;

class PushController extends Controller
{

    public function index()
    {
        $users = User::where('type','tenant')->get();
        return view('push.index', compact('users'));


        // if (\Auth::user()->can('manage push')) {
        //     $push = Push::where('parent_id',parentId())->get();
        //     return view('push.index', compact('push'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission Denied!'));
        // }
    }


    public function create()
    {
        $push = Push::$push;
        return view('type.create', compact('push'));
    }


    public function store(Request $request)
    {
        
        $validator = \Validator::make($request->all(), [
            'user_ids' => 'required|array|min:1', // At least one user must be selected
            'subject'  => 'required|string',
            'message'  => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }
        // if (\Auth::user()->can('create push')) {
            // $validator = \Validator::make(
            //     $request->all(), [
            //         'user_ids' => 'required|array',
            //         'subject'  => 'required|string',
            //         'message'  => 'required|string',

            // ],
            // );
            // if ($validator->fails()) {
            //     $messages = $validator->getMessageBag();
            //     return redirect()->back()->with('error', $messages->first());
            // }

            $users = User::whereIn('id', $request->user_ids)->get();
            // dd($users);

            $details = [
                'subject' => $request->subject,
                'message' => $request->message
            ];
            // dd($details);
            foreach ($users as $user) {
                Mail::to($user->email)->send(new BulkEmail($details));
            }
            // foreach ($users as $user) {
            //     Mail::to($user->email)->send(new BulkEmail([
            //         'subject' => $request->subject,
            //         'message' => $request->message
            //     ]));
            // }
            return response()->json([
                'status' => 'success',
                'message' => 'Emails sent successfully.'
            ], 200);
            // return redirect()->back()->with('message', __('Emails sent successfully'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission Denied!'));
        // }
    }


    public function show(Type $type)
    {
        //
    }


    public function edit(Type $type)
    {

        $push = Push::$push;
        return view('type.edit', compact('types', 'type'));
    }


    public function update(Request $request, Type $type)
    {
        if (\Auth::user()->can('edit types')) {
            $validator = \Validator::make(
                $request->all(), [
                'title' => 'required',
                'type' => 'required',

            ],
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            
            $type->title = $request->title;
            $type->type = $request->type;
            $type->parent_id =parentId();
            $type->save();

            return redirect()->back()->with('success', __('Type successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }


    public function destroy(Type $type)
    {
        if (\Auth::user()->can('delete types')) {
            $type->delete();
            return redirect()->back()->with('success', 'Type successfully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }
}
