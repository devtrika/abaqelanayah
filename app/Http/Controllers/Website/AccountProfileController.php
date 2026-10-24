<?php

namespace App\Http\Controllers\Website;

use App\Http\Requests\UpdateProfileRequest;

class AccountProfileController {

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit() {

        return view('website.account.profile.edit', [
            'account' => auth()->user(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\UpdateProfileRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProfileRequest $request) {

        $user = \App\Models\User::where('id', auth()->user()->id)->first();

        $user->first_name = $request['first_name'];
        $user->last_name = $request['last_name'];
        //  $user->email = $request['email'];
        if ($request['password']) {
            $this->bcryptPassword($request);
            $user->password = $request['password'];
        }
//        $user->phone = $request['phone'];
        $user->city = $request['city'];
        $user->region = $request['region'];
        $user->block = $request['block'];
        $user->street = $request['street'];
        $user->avenue = $request['avenue'];
        $user->building = $request['building'];
        $user->floor = $request['floor'];
        $user->flat = $request['flat'];
        $user->birthday = $request['birthday'];
//        $user->phone = $request['phone'];
        $user->save();

        if ($request['password']) {
            \Auth::logout();
            return redirect('login')->with('success', trans('user::messages.users.reset_password_email_sent'));
        }

        return back()->with('success', trans('account::messages.profile_updated'));
    }

    private function bcryptPassword($request) {
        if ($request->filled('password')) {
            return $request->merge(['password' => bcrypt($request->password)]);
        }

        unset($request['password']);
    }

}
