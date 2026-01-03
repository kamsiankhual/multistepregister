<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.registerstep1');
    }

    // /**
    //  * Handle an incoming registration request.
    //  *
    //  * @throws \Illuminate\Validation\ValidationException
    //  */
    // public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     event(new Registered($user));

    //     Auth::login($user);

    //     return redirect(route('dashboard', absolute: false));
    // }

    public function createstep1(){
        return view('auth.registerstep1');
    }

    public function storestep1(Request $request){
        $request->validate([
            'firstname'=>'required|string|max:100',
            'lastname'=>'required|string|max:100',
            'dob'=>'required|date'
        ]);

        //store in session
        $request->session()->put('datas',$request->only('firstname','lastname','dob'));

        return redirect(route('register.step2'));
    }

    //step2
    public function createstep2(){
        return view('auth.registerstep2');
    }

    public function storestep2(Request $request){
        $request->validate([
            'email'=>'required|email|string|lowercase|max:100|unique:users',
            'password'=>'required|string|min:8|confirmed'
        ]);

        //get session
        $datas = $request->session()->get('datas');

        //append in session
        $step2datas = array_merge($datas,$request->only('email','password'));
        $request->session()->put('datas',$step2datas);

        return redirect()->route('register.step3');
    }

    //step3
    public function createstep3(){
        return view('auth.registerstep3');
    }

    public function storestep3(Request $request){
        $request->validate([
            'age'=>'required|integer|between:20,60',
            'address'=>'nullable|string|max:300',
            'passport'=>'required|string:max:20'
        ]);

        //get step1,2 session
        $datas = $request->session()->get('datas');

        //check if step1,2 exists
        if(!$datas){
            return redirect()->route('register.step1')->with('error','Registration missing, Try Again!');
        }

        //store in users table now
        $user = User::create([
            'firstname'=>$datas['firstname'],
            'lastname'=>$datas['lastname'],
            'dob'=>$datas['dob'],
            'email'=>$datas['email'],
            'password'=> Hash::make($datas['password']),
            'age'=>$request['age'],
            'address'=>$request['address'],
            'passport'=>$request['passport']
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));

    }
}
