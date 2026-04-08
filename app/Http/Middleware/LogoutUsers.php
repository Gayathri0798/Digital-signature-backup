<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use DB;
use Carbon\Carbon;
use Session;
use Illuminate\Http\Request;

class LogoutUsers
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    { 
        $user_id = '';
        if(!empty(Auth::User()->id)) { 
            $user_id = Auth::User()->id; 
            $logined_user = DB::table('users') 
                                ->where('is_logged_in',1)  
                                ->where('id','<>', 1)
                                ->get();
            $active_user = DB::table('users') 
                                ->where('is_logged_in',1)
                                ->where('user_logout',1) 
                                ->where('id','<>', 1)
                                ->get();
        
        //dd($active_user);
        $minutes=0;
        if(!empty($logined_user)) {
            foreach($logined_user as $logined_user) {
                $last_activity = $logined_user->last_logout_at;
                $current_times = Carbon::now(); 
                $start_time = strtotime($last_activity);  
                $end_time = strtotime($current_times );   
            // Formulate the Difference between two dates 
                $diff = abs($end_time - $start_time); 
                $years = floor($diff / (365*60*60*24));   
                $months = floor(($diff - $years * 365*60*60*24) 
                                               / (30*60*60*24));   
                $days = floor(($diff - $years * 365*60*60*24 -  
                             $months*30*60*60*24)/ (60*60*24));  
                $hours = floor(($diff - $years * 365*60*60*24 
                    - $months*30*60*60*24 - $days*60*60*24) 
                                                / (60*60));   
                $minutes = floor(($diff - $years * 365*60*60*24 
                        - $months*30*60*60*24 - $days*60*60*24 
                                        - $hours*60*60)/ 60);  
                $seconds = floor(($diff - $years * 365*60*60*24 
                        - $months*30*60*60*24 - $days*60*60*24 
                                - $hours*60*60 - $minutes*60));

                //user will terminated on when session in more then 20 minutes
                if($minutes>=20) { 
                    if(!empty(Auth::User()->id)) { 
                        if( !empty($logined_user->id) ) {
                            if(Auth::User()->id == $logined_user->id) {
                                $customer_users = DB::table('users') 
                                                ->where('id',$logined_user->id)
                                                ->update( ['is_logged_in' => 0, 'user_logout' => 0, 'last_logout_at' => Carbon::now()] );
                                Auth::logout(); 
                                return redirect('/');
                            }
                        } 
                    }     
                }
            }
            
        }
           
        //user will be terminated on admin click                                 
        if (!empty($active_user)) {  
            foreach($active_user as $active_user) { 
                if(!empty(Auth::User()->id)) {
                    if(Auth::User()->id == $active_user->id) {
                        $customer_users = DB::table('users') 
                                        ->where('id',$active_user->id)
                                        ->update( ['is_logged_in' => 0, 'user_logout' => 0, 'last_logout_at' => Carbon::now()] );
                        Auth::logout(); 
                        return redirect('/');
                    }
                }
            }
        }

      }  

        return $next($request);
    }
}
