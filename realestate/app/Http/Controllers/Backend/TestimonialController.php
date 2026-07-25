<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Intervention\Image\Facades\Image;

class TestimonialController extends Controller
{
    public function AllTestimonials()
    {
        $testimonial = Testimonial::latest()->get();
        return view('backend.testimonial.all_testimonial', compact('testimonial'));
    }

    public function AddTestimonials()
    {
        return view('backend.testimonial.add_testimonial');
    }

    public function StoreTestimonials(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|unique:testimonials|max:200',
            'position' => 'required|max:200',
            'message' => 'required|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        Image::make($image)->resize(100, 100)->save('upload/testimonial/' . $name_gen);
        $save_url = 'upload/testimonial/' . $name_gen;

        Testimonial::insert([
            'name' => $request->name,
            'position' => $request->position,
            'message' => $request->message,
            'image' => $save_url,
        ]);

        $notification = [
            'message' => 'Testimonial Inserted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.testimonials')->with($notification);
    }

    public function EditTestimonials($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('backend.testimonial.edit_testimonial', compact('testimonial'));
    }

    public function UpdateTestimonials(Request $request)
    {
        $test_id = $request->id;

        // Validate the request data
        $request->validate([
            'name' => 'required|unique:testimonials,name,' . $test_id . '|max:200',
            'position' => 'required|max:200',
            'message' => 'required|max:500',
            'image' => 'image|mimes:jpg,jpeg,png|max:2048', // Image is optional
        ]);

        if ($request->file('image')) {
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::make($image)->resize(100, 100)->save('upload/testimonial/' . $name_gen);
            $save_url = 'upload/testimonial/' . $name_gen;

            Testimonial::findOrFail($test_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'message' => $request->message,
                'image' => $save_url,
            ]);
        } else {
            Testimonial::findOrFail($test_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'message' => $request->message,
            ]);
        }

        $notification = [
            'message' => 'Testimonial Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.testimonials')->with($notification);
    }

    public function DeleteTestimonials($id)
    {
        $test = Testimonial::findOrFail($id);
        $img = $test->image;
        unlink($img);

        Testimonial::findOrFail($id)->delete();

        $notification = [
            'message' => 'Testimonial Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }
}
