<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Gate;

use Symfony\Component\HttpFoundation\Response;
use Validator;

class RegisterController extends Controller
{
     /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
   public function register(Request $request)
   {
        $validatedData = $request->validate([
            'name'=>'required|max:55',
            'email'=>'email|required|unique:users',
            'password'=>'required'
        ]);

        $validatedData['password'] = bcrypt($request->password);

        $user = User::create($validatedData);
         $user->roles()->sync($request->input('roles', []));

        $accessToken = $user->createToken('authToken')->accessToken;

        return response(['user'=> $user, 'access_token'=> $accessToken]);
       
   }


   public function login(Request $request)
   {
        $loginData = $request->validate([
            'email' => 'email|required',
            'password' => 'required'
        ]);
       
        if(!auth()->attempt($loginData)) {
            return response(['message'=>'Invalid credentials']);
        }

        $accessToken = auth()->user()->createToken('authToken')->accessToken;
         $userId = Auth::user()->id;
        // $user = DB::table('role_user')->where('user_id', $userId)->select('role_id')->get();
     //   $user = Role::with('users')->where('user_id', $userId)->firstOrFail();
          $user = DB::table('users')
        ->rightJoin('role_user', 'users.id', '=', 'role_user.user_id')
        ->where('users.id', $userId)
         ->select('users.*','role_user.role_id')->get(); 
         //$collection=$user->all();


//$collection = collect($user);

//$unique_data = $collection->unique('name')->values()->all();

          $accessToken = auth()->user()->createToken('authToken')->accessToken;
          return response(['user' => $user, 'access_token' => $accessToken]);
     //   $response=response(['user'=> $user,]);
      // return $response;
       
       // $data = json_decode((string) $response->->getContent());

        //return $collection;

   }

public function forgot(Request $request)
   {
        $validatedData = $request->validate([
           
          
             'email'=>'required'
            
        ]);


$user = User::where('email',$request['email'])->first();
if($user)
{
       
  $otp = rand(100000, 999999);
  $uid = 5;
  $email = $request['email'];
  $subject = 'Forgot Password OTP For RWA';
  $content=urlencode("One Time Password for your User ID is : $otp");
  $from ='RWA';



  $url = 'http://stg.joinradix.com/api/v1/uvamails/?uid='.$uid.'&email='.$email.'&msg='.$content.'&from='.$from.'&subject='.$subject.'';
  
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$returndata = curl_exec($ch);
$err = curl_error($ch);
      curl_close($ch);

     // return($err);
      if($err) {
    return response(['message'=>'Fail', 'message' => $err]);
} else {

        $datan = $user->update(['otp' =>$otp]);

    return response(['message'=>'Success Otp Sent','otp'=>$otp,'mo'=>$email]);
}
    


       
       }
       else{
   
            return response(['message'=>'Fail', 'user'=> 'Your mobile number not match in our system']);

    
       }
   }


public function verifyotp(Request $request)
   {

  $otp = trim($request['otp']);
        if($otp==''){
            return response(['message'=>'Please Enter Otp']);
        }
        else{


$user = User::where('email',$request['email'])->where('otp', '=', $otp)->first();
       
if($user)
{
 $passwrdo = bcrypt($request->password);

     $data =$user->update(['password' => $passwrdo]);
     
     return response(['message'=>'Success', 'msg'=>'password Udated success']);

}
else{
return response(['message'=>'invalid Otp']); 

}
}

   }


 public function getprofile($id)
    {
      
      
         $users=User::where('id',$id)->first();
         $roles = DB::table('roles')
            ->leftJoin('role_user', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $id)
            ->get();
               
         return response(['users'=>$users, 'roles'=>$roles]);

    }


   public function logout()
    {
        if (Auth::check()) {
            Auth::user()->authAcessToken()->delete();
            return response(['success'=>'logged out']);
        }
        return response(['unauthrised'=>'401']);
    }

}

