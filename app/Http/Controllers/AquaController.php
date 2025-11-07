<?php

namespace App\Http\Controllers;

use App\Models\Aqua;
use Illuminate\Http\Request;

class AquaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('/index');
    }
     public function blog()
    {
        return view('/blog');
    }
     public function about()
    {
        return view('/about');
    }
    public function contact()
    {
        return view('/contact');
    }
    public function involved()
    {
        return view('/involved');
    }
     public function projects()
    {
        return view('/projects');
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    public function retrieve()
    {
        $contacts = Aqua::all();
        return view('retrieve',compact('contacts'));
    }

    



    public function edit($id)
    {
        $contact = Aqua::findOrFail($id);
        return view('edit', compact('contact'));
    }

    public function update(Request $request, $id)
{
    $contact = Aqua::findOrFail($id);

    $contact->name = $request->name;
    $contact->email = $request->email;
    $contact->subject = $request->subject;
    $contact->message = $request->message;

    $contact->save();

    return redirect()->route('retrieve')->with('success', 'Contact updated successfully!');
}



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $store=new Aqua();
        $store->name=$request ->input('name');
        $store->email=$request ->input('email');
        $store->subject=$request ->input('subject');
        $store->message=$request ->input('message');
        $store->save();

           
    return redirect()->back()->with('success', 'Record saved!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Aqua  $aqua
     * @return \Illuminate\Http\Response
     */
    public function show(Aqua $aqua)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Aqua  $aqua
     * @return \Illuminate\Http\Response
     */
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Aqua  $aqua
     * @return \Illuminate\Http\Response
     */
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Aqua  $aqua
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        $contacts= Aqua::findOrFail($id);
        $contacts->delete();
        return redirect()->route('retrieve');
    }

   
}
