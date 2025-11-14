<?php

namespace App\Repositories;
use App\Models\Committee;

class CommitteeRepository{

    public function pluck(){
        // return Committee::orderBy('name')->pluck('name', 'id');
        $data = [];
        $committees = Committee::orderBy('name')->get();
        foreach ($committees as $committee) {
            $data[$committee->id] = $committee->name . " (" . $committee->students()->count() . ")";
        }
        return $data;
    }
}
