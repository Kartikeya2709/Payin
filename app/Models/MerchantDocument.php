<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchantDocument extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function DocumentType() {
        return $this->hasOne(Document::class, 'id', 'document_type');
    }   
}
