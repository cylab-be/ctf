<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $filename
 * @property int $question_id
 * @property Question $question
 */
class QuestionFile extends Model
{
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
    
    public function basename() : string
    {
        return basename($this->filename);
    }
}
