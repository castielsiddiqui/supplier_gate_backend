<?php
/**
 * Created by PhpStorm.
 * User: foda
 * Date: 1/18/2019
 * Time: 6:11 PM
 */

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Areas
 *
 * @property integer $id
 * @property string $area
 * @method static \Illuminate\Database\Query\Builder|\App\Areas whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Areas whereArea($value)
 */

class Areas extends model
{
    protected $table = 'areas';

    public static function getAllAreas()
    {
        return \DB::table('areas')
            ->select([
                'id',
                'area'
            ])
            ->get();
    }

    public static function addArea($area)
    {
        return \DB::table('areas')
            ->insert(['area' => $area]);
    }
}
