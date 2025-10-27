<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\SystemMessage
 *
 * @property integer $id
 * @property integer $code
 * @property string $message
 * @property string $msg
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereCode($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereMessage($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereMsg($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereUpdatedAt($value)
 */
class SystemMessage extends Model
{
    //
}
