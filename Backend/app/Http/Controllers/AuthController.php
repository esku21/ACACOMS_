<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{


public function register(Request $request)
{

$user = User::create([

'name'=>$request->name,

'email'=>$request->email,

'password'=>Hash::make($request->password),

'role'=>$request->role ?? 'user'

]);


return response()->json([
"message"=>"User created",
"user"=>$user
]);

}



public function login(Request $request)
{


$user = User::where(
'email',
$request->email
)->first();


if(!$user || !Hash::check(
$request->password,
$user->password
))
{

return response()->json([
"message"=>"Invalid login"
],401);

}



$token=$user->createToken(
"ACACOMS"
)->plainTextToken;



return response()->json([

"token"=>$token,

"user"=>$user

]);


}


}