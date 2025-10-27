<?php
/**
 * Created by PhpStorm.
 * User: foda
 * Date: 1/18/2019
 * Time: 6:38 PM
 */

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Orders
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $item_id
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereUserId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\SystemMessage whereItemId($value)
 */

class Orders extends model
{
    protected $table = 'orders';
}