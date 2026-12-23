<?php
namespace App\Http\Controllers\API\EA\EA2;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Utils\DataUtil;
use App\Utils\ValidationUtil;
use App\Utils\VerifyUtil;

class EA201Controller extends Controller
{
    // 庫存調整單：取得各產品目前庫存數（修改舊單時，先扣掉本單已入帳的數量）
    static public function getStockNum(Request $request)
    {
        if (ValidationUtil::isJSONString($request->getContent()))
            $data = DataUtil::convertToArray(json_decode($request->getContent()));
        else
            abort(400);

        $depot = $data['depot_code'];
        $codes = $data['products'];
        $stock = [];
        foreach ($codes as $code) {
            $stock[$code] = (float) DB::table('EA204_79')
                ->where('depot_code', $depot)->where('product_code', $code)->value('num');
        }

        if (!empty($data['adjust_id']) && !VerifyUtil::pageVerifyConfirmation(58)) {
            $head = DB::table('EA201_50')->where('id', $data['adjust_id'])->first();
            if ($head && $head->depot_code == $depot) {
                $rows = DB::table('EA201_51')->where('parent_id', $head->id)->whereIn('product_code', $codes)->get();
                foreach ($rows as $r) {
                    $stock[$r->product_code] -= (float) $r->body_num * (float) $r->body_rate;
                }
            }
        }
        return response()->json($stock);
    }
}
