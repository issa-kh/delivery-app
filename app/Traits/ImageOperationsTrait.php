<?php 

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ImageOperationsTrait {
    public function uploadImage(Request $request, $fileName, $directory){
        if($request->hasFile($fileName)){
            $file = $request->file($fileName);
            $path = $file->store($directory,'public');
            return "storage/$path";
        }
        return null;

    }
    public function deleteImage($filePath){
        $filePath = str_replace('storage/', '', $filePath) ;
    

        if(Storage::disk('public')->exists($filePath)){
            

            Storage::disk('public')->delete($filePath);
            

            

        }
        
        

    
    }
}