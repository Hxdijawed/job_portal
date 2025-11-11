<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\RegisterUserRequest;
use App\Models\Category;
use App\Models\JobType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;

class AccountController extends Controller
{
    //THIS METHOD WILL SHOW USER REGISTRATION PAGE
    public function registration()
    {
        return view('front.account.registration');
    }
    //THIS METHOD WILL SAVE A USER
    public function processRegistration(RegisterUserRequest $request)
    {
        $data = $request->validated();
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        // Flash success message
        session()->flash('success', 'You Have Been Registered Successfully');
    }
    //THIS METHOD WILL SHOW USER LOGIN PAGE
    public function login()
    {
        return view('front.account.login');
    }
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->passes()) {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

                return redirect()->route('account.profile');
            } else {
                return redirect()->route('account.login')->with('error', 'Either Email Or Password Is Incorrect');
            }
        } else {
            return redirect()->route('account.login')
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }
    }
    public function profile()
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        return view('front.account.profile', [
            'user' => $user
        ]);
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('account.login');
    }
    public function updateProfile(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:5|max:20',
            'email' => 'required|email|unique:users,email,' . $id
        ]);

        if ($validator->passes()) {
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->designation = $request->designation;
            $user->mobile = $request->mobile;
            $user->save();

            session()->flash('success', 'Profile Updated Successfully');
            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    public function updateProfilePic(Request $request)
    {
        $id = Auth::user()->id;

        $validator = Validator::make($request->all(), [
            'image' => 'required|image'
        ]);

        if ($validator->passes()) {
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $id . '-' . time() . '.' . $ext;

            $image->move(public_path('/profile_pic'), $imageName);

            $sourcePath = public_path('/profile_pic/') . $imageName;
            $manager = new ImageManager(Driver::class);
            $img = $manager->read($sourcePath);
            $img->cover(150, 150);
            $img->toPng()->save(public_path('/profile_pic/thumb/') . $imageName);

            // delete old profile pic
            $oldImage = Auth::user()->image;
            if ($oldImage) {
                File::delete(public_path('/profile_pic/') . $oldImage);
                File::delete(public_path('/profile_pic/thumb/') . $oldImage);
            }

            User::where('id', $id)->update(['image' => $imageName]);

            session()->flash('success', 'Profile Picture Updated Successfully');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
    }
    public function createJob()
    {
        $categories = Category::active()->OrderedByName()->get();
        $jobTypes = JobType::active()->OrderedByName()->get();

        return view('front.account.job.create', [
            'categories' => $categories,
            'jobTypes' => $jobTypes
        ]);
    }
    public function saveJob(Request $request)
    {

        $rules = [
            'title' => 'required|min:5|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:60',
            'description' => 'required',
            'company_name' => 'required|min:5|max:50',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes()) {
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
}
