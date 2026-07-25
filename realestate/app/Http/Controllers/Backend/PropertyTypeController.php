<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PropertyType;
use App\Models\Amenities;

class PropertyTypeController extends Controller
{
    // Method to fetch and display all property types
    public function AllType()
    {
        // Fetch all property types from the database, ordered by the most recent first
        $types = PropertyType::latest()->get();
        
        // Return a view named 'backend.type.all_type' and pass the fetched property types to it
        return view('backend.type.all_type', compact('types'));
    }

    public function AddType()
    {
        return view('backend.type.add_type');
    }

    public function StoreType(Request $request)
    {
        // Validate the request data with unique validation
        $request->validate([
            'type_name' => 'required|unique:property_types|max:200',
            'type_icon' => 'required',
        ]);

        // Insert the new property type into the database
        PropertyType::insert([
            'type_name' => $request->type_name,
            'type_icon' => $request->type_icon,
        ]);

        // Create a notification array
        $notification = array(
            'message' => 'Property Type Created successfully',
            'alert-type' => 'success'
        );
    
        // Redirect back to the previous page with the notification
        return redirect()->route('all.type')->with($notification);
    }

    public function EditType($id)
    {
        // Find the property type by ID, or fail if not found
        $types = PropertyType::FindOrFail($id);
        
        // Return the edit view with the property type data
        return view('backend.type.edit_type', compact('types'));
    }

    public function UpdateType(Request $request)
    {
        $pid = $request->id;

        // Validate the request data, excluding the current record from the uniqueness check
        $request->validate([
            'type_name' => 'required|unique:property_types,type_name,' . $pid . '|max:200',
            'type_icon' => 'required',
        ]);

        // Update the property type with the new data
        PropertyType::FindOrFail($pid)->update([
            'type_name' => $request->type_name,
            'type_icon' => $request->type_icon,
        ]);

        // Create a notification array
        $notification = array(
            'message' => 'Property Type updated successfully',
            'alert-type' => 'success'
        );
    
        // Redirect back to the previous page with the notification
        return redirect()->route('all.type')->with($notification);
    }

    public function DeleteType($id)
    {
        // Find and delete the property type by ID
        PropertyType::FindOrFail($id)->delete();

        // Create a notification array
        $notification = array(
            'message' => 'Property Type deleted successfully',
            'alert-type' => 'success'
        );
        
        // Redirect back to the previous page with the notification
        return redirect()->back()->with($notification);
    }

    ///////////////////////Amenities methods//////////////////////////

    public function AllAmenitie()
    {
        // Fetch all amenities from the database, ordered by the most recent first
        $amenities = Amenities::latest()->get();
        
        // Return a view named 'backend.amenities.all_amenities' and pass the fetched amenities to it
        return view('backend.amenities.all_amenities', compact('amenities'));
    }

    public function AddAmenitie()
    {
        return view('backend.amenities.add_amenities');
    }

    public function StoreAmenitie(Request $request)
    {
        // Validate the request data with unique validation
        $request->validate([
            'amenitis_name' => 'required|unique:amenities|max:200',
        ]);

        // Insert the new amenity into the database
        Amenities::insert([
            'amenitis_name' => $request->amenitis_name,
        ]);

        // Create a notification array
        $notification = array(
            'message' => 'Amenity created successfully',
            'alert-type' => 'success'
        );

        // Redirect back to the previous page with the notification
        return redirect()->route('all.amenitie')->with($notification);
    }

    public function EditAmenitie($id)
    {
        // Find the amenity by ID, or fail if not found
        $amenities = Amenities::FindOrFail($id);
        
        // Return the edit view with the amenity data
        return view('backend.amenities.edit_amenities', compact('amenities'));
    }

    public function UpdateAmenitie(Request $request)
    {
        $ame = $request->id;

        // Validate the request data, excluding the current record from the uniqueness check
        $request->validate([
            'amenitis_name' => 'required|unique:amenities,amenitis_name,' . $ame . '|max:200',
        ]);

        // Update the amenity with the new data
        Amenities::FindOrFail($ame)->update([
            'amenitis_name' => $request->amenitis_name,
        ]);

        // Create a notification array
        $notification = array(
            'message' => 'Amenity updated successfully',
            'alert-type' => 'success'
        );

        // Redirect back to the previous page with the notification
        return redirect()->route('all.amenitie')->with($notification);
    }

    public function DeleteAmenitie($id)
    {
        // Find and delete the amenity by ID
        Amenities::FindOrFail($id)->delete();

        // Create a notification array
        $notification = array(
            'message' => 'Amenity deleted successfully',
            'alert-type' => 'success'
        );
        
        // Redirect back to the previous page with the notification
        return redirect()->back()->with($notification);
    }
}

