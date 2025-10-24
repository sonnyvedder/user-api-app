<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="User API Documentation",
 *      description="Laravel RESTful API for User Management with Email & Role",
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 * @OA\Tag(
 *     name="Users",
 *     description="User management endpoints"
 * )
 */

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
        $this->userService = $userService;
    }
    /**
     * @OA\Get(
     *     path="/api/users",
     *     summary="List all users with role and edit permission",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Admin User"),
     *                 @OA\Property(property="email", type="string", example="admin@userapi.com"),
     *                 @OA\Property(property="role", type="string", example="Administrator"),
     *                 @OA\Property(property="can_edit", type="boolean", example=true)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        try {

            if(null == $request->bearerToken()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $user = auth()->user();

            //adding reuqest user authentic role to set data can_edit is true or false
            $request->merge(['user_role' => $user->role, 'user_id' => $user->id]);

            //Fetch users with limit and offset
            if(null === $request->input('limit') && null === $request->input('offset')) {
                $request->merge(['limit' => 10, 'offset' => 0]);
            }

            //Get all total users to set pagination
            $total = $this->userService->getCount($request);
            if(null == $request->input('page')) {
                $pages = 1;
            } else {
                if($request->input('page') < 1) {
                    $pages = 1;
                } else{
                    $pages = (int) $request->input('page');
                }
            }

            if(null !== $request->input('page')) {
                $offset = ($request->input('page') - 1) * $request->input('limit');
                $request->merge(['offset' => $offset]);
            }

            $result = $this->userService->index($request);
            if($total > 0){
                return response()->json([
                    "page" => $pages,
                    "users" => $result
                ]);
            } else {
                return response()->json([
                    "message" => "No users found."
                ]);
            }
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage() ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function show(Request $request, $id)
    {
        //find user by id
        $user = $this->userService->show($id);
        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }
        return response()->json($user);
    }

    /**
     * @OA\Post(
     *     path="/api/users",
     *     summary="Create a new user and send an email notification",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","role"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", example="john@example.com"),
     *             @OA\Property(property="password", type="string", example="123456"),
     *             @OA\Property(property="role", type="string", example="User")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User created successfully and email sent",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User created successfully and email sent."),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=2),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="john@example.com"),
     *                 @OA\Property(property="role", type="string", example="User")
     *             )
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $userAdmin = $this->userService->getUserAdmin();
        debugCode($userAdmin);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $this->userService->store($request->all());

        //Send Mail to New User and Administrator Email
        $dataEmailUser = [
            'name' => $user->name,
            'message' => 'This is your account data' . $user
        ];

        try {
            Mail::to($user->email)->send(new SendMail($dataEmailUser));
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while send email.'], 500);
        }

        $userAdmin = $this->userService->getUserAdmin();

        $dataEmailAdmin = [
            'name' => $userAdmin->name,
            'message' => 'This is information about new account data' . $user
        ];

        try {
            Mail::to($userAdmin->email)->send(new SendMail($dataEmailAdmin));
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while send email.'], 500);
        }

        return response()->json($user, 201);

    }
}
