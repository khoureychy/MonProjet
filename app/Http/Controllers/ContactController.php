<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request as HttpRequest; // Alias pour éviter les conflits
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();
        return view('admin.home', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(HttpRequest $request) // Utilisation de l'alias HttpRequest
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'telephone' => 'required',
        ]);

        Contact::create($request->all());

        return redirect()->route('contacts.index')->with('success', 'Contact créé avec succès.');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(HttpRequest $request, Contact $contact) // Utilisation de l'alias HttpRequest
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'telephone' => 'required',
        ]);

        $contact->update($request->all());

        return redirect()->route('contacts.index')->with('success', 'Contact mis à jour avec succès.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact supprimé avec succès.');
    }
}
