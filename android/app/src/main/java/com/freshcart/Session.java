package com.freshcart;

import android.content.Context;
import android.content.SharedPreferences;

/** Stores id, role and token. The password is never saved. */
public class Session {
    private final SharedPreferences prefs;

    public Session(Context c) { prefs = c.getSharedPreferences("session", Context.MODE_PRIVATE); }

    public void save(int id, String role, String token) {
        prefs.edit().putInt("id", id).putString("role", role).putString("token", token).apply();
    }

    public int id() { return prefs.getInt("id", 0); }
    public String role() { return prefs.getString("role", ""); }
    public String token() { return prefs.getString("token", null); }
    public void clear() { prefs.edit().clear().apply(); }
}
