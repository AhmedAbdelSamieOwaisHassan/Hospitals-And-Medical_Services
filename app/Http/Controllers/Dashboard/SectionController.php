<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSectionRequest;
use App\Interfaces\Sections\SectionRepositoryInterface;

class SectionController extends Controller
{
    private $Section;

    //     الي جواة كلها  Method لان انا بندة علي ال    SectionRepositoryInterface انا هنا بنده علي ال
    public function __construct(SectionRepositoryInterface $Section)
    {
        //   هيا بتساوي المتغيير  $this->Section اول ماادنادي علي كلمة اسمها
        // SectionRepositoryInterface هو هيفهم ان انا بنادي علي
        $this->Section = $Section;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->Section->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSectionRequest $request)
    {
        return $this->Section->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->Section->show($id);

        // return $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSectionRequest $request, string $id)
    {
        return $this->Section->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(StoreSectionRequest $request)
    // {
    //     return $this->Section->destroy($request);
    // }
    public function destroy(string $id)
    {
        return $this->Section->destroy(
            (object) ['id' => $id]
        );
    }
}
