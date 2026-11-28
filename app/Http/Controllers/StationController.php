<?php

namespace App\Http\Controllers;

use App\Models\ActivationCode;
use App\Models\Station;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::orderBy('order')->get();
        return view('index', compact('stations'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $row = ActivationCode::where('code', $request->code)
            ->whereNull('used_at')
            ->first();

        if (! $row) {
            return response()->json(['ok' => false], 422);
        }

        session()->put('station_code_id', $row->id);

        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        if (! session('station_code_id')) {
            return redirect()->route('station.index')->with('error', 'يلزم كود تفعيل');
        }

        // التحقق من المدخلات
        $validated = $request->validate([
            'name' => 'required|unique:stations,name',
        ]);

        DB::transaction(function () use ($validated) {
            $code = ActivationCode::whereKey(session('station_code_id'))
                ->lockForUpdate()
                ->first();

            if (! $code || $code->used_at !== null) {
                abort(422);
            }

            $orderNum = Station::max('order') + 1;
            // إنشاء محطة جديدة
            $station = new Station();
            $station->name = $validated['name'];
            $station->order = $orderNum;
            $station->save();

            // إرفاق المحطة تلقائيًا بكل مستخدم يملك دور admin
            // حتى تظهر لديهم فورًا في صفحة المحطات دون حاجة لتحديد يدوي
            User::role('admin')->get()->each(
                fn ($user) => $user->stations()->syncWithoutDetaching([$station->id])
            );

            $code->update([
                'used_at' => now(),
                'used_by' => auth()->id(),
            ]);

            session()->forget('station_code_id');
        });

        // إعادة توجيه مع رسالة نجاح
        return redirect()->route('station.index')->with('success', 'تمت إضافة الطرمبة بنجاح ✅');
    }

    public function update(Request $request, Station $station)
    {
        $request->validate([
            'name' => ['required', Rule::unique('stations', 'name')->ignore($station->id)],
        ]);

        $station->update([
            'name' => $request->name,
        ]);

        return redirect()->route('station.index')->with('success', 'تم تعديل الطرمبة بنجاح ✅');
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return redirect()->route('station.index')->with('success', 'تم حذف الطرمبة بنجاح ✅');
    }
}
