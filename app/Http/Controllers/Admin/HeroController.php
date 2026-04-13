<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    
    
      public function index()
{
    $hero = Hero::first();
    return view('admin.hero.index', compact('hero'));
}
    
public function create()
{
    return redirect()->route('admin.hero.index');
}

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('heroes', 'public');
    }

    Hero::create([
    'title'       => $request->title,
    'slogan'      => $request->subtitle,
    'btn_link'    => $request->btn_url ?? '#',
    'btn_content' => $request->btn_text ?? 'Get Started',
    'image'       => $imagePath,
]);
    

    return redirect()->route('admin.hero.index')->with('success', 'Hero created!');
}

    public function edit(Hero $hero)
    {
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'title'       => 'required',
            'slogan'      => 'required',
            'btn_link'    => 'required',
            'btn_content' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('heroes', 'public');
            $hero->image = $imagePath;
        }

        $hero->update([
            'title'       => $request->title,
            'slogan'      => $request->slogan,
            'btn_link'    => $request->btn_link,
            'btn_content' => $request->btn_content,
            'image'       => $hero->image,
        ]);

        return redirect()->route('admin.hero.index')->with('success', 'Hero updated!');
    }

    public function destroy(Hero $hero)
    {
        $hero->delete();
        return redirect()->route('admin.hero.index')->with('success', 'Hero deleted!');
    }
}