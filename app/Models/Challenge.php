<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

// Only the uploaded TXT keeps its original filename. Never persist an answer copy.
#[Fillable(['teacher_id', 'hint', 'storage_key'])]
class Challenge extends Model {}
