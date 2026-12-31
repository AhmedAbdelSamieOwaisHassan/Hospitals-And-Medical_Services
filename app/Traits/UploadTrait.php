<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait UploadTrait
{
    public function verifyAndStoreImage(Request $request, $inputname, $foldername, $disk, $imageable_id, $imageable_type)
    {
        if ($request->hasFile($inputname)) {
            // Check img
            if (!$request->file($inputname)->isValid()) {
                flash('Invalid Image!')->error()->important();

                return redirect()->back()->withInput();
            }
            $photo = $request->file($inputname);
            // \Str::slug علشان لو ضايف صورة يضيفها بي اسم الشخص نفسو ويعملي - مع الاسم
            // AhmedA --> Ahmed-A
            $name = \Str::slug($request->input('name'));
            // علشان يضيف الامتداد بتاعها بتاع الصورة هل هيا .pdf ولااية
            $filename = $name.'.'.$photo->getClientOriginalExtension();
            // insert img
            $Image = new Image();
            $Image->filename = $filename;
            // imageable_id  علشان احدد الصورة الي اضافت دي تبع مين
            $Image->imageable_id = $imageable_id;
            $Image->imageable_type = $imageable_type;
            $Image->save();

            return $request->file($inputname)->storeAs($foldername, $filename, $disk);
        }

        return null;
    }

    public function verifyAndStoreImageForeach($varforeach, $foldername, $disk, $imageable_id, $imageable_type)
    {
        // insert Image
        $Image = new Image();
        $Image->filename = $varforeach->getClientOriginalName();
        $Image->imageable_id = $imageable_id;
        $Image->imageable_type = $imageable_type;
        $Image->save();

        return $varforeach->storeAs($foldername, $varforeach->getClientOriginalName(), $disk);
    }

    public function Delete_attachment($disk, $path, $id)
    {
        Storage::disk($disk)->delete($path);
        Image::where('imageable_id', $id)->delete();
    }
}
