package com.freshcart;

import android.os.Bundle;
import android.view.View;
import android.widget.EditText;
import android.widget.Toast;
import androidx.fragment.app.Fragment;
import androidx.navigation.fragment.NavHostFragment;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;
import org.json.JSONException;
import org.json.JSONObject;

public class LoginFragment extends Fragment {
    private static final String URL = "http://192.168.1.103/freshcart/auth.php";
    private RequestQueue queue;
    private EditText username, password;

    public LoginFragment() { super(R.layout.fragment_login); }

    @Override
    public void onViewCreated(View view, Bundle state) {
        if (new Session(requireContext()).token() != null) { openHome(); return; }
        queue = Volley.newRequestQueue(requireContext());
        username = view.findViewById(R.id.username);
        password = view.findViewById(R.id.password);
        view.findViewById(R.id.login).setOnClickListener(v -> send("login"));
        view.findViewById(R.id.register).setOnClickListener(v -> send("register"));
    }

    private void send(String action) {
        String name = username.getText().toString().trim();
        String pass = password.getText().toString();
        if (name.length() < 3) { username.setError("At least 3 characters"); return; }
        if (pass.length() < 6) { password.setError("At least 6 characters"); return; }
        JSONObject body = new JSONObject();
        try {
            body.put("action", action).put("username", name).put("password", pass);
        } catch (JSONException e) { return; }

        queue.add(new JsonObjectRequest(Request.Method.POST, URL, body, r -> {
            if (!isAdded()) return;
            new Session(requireContext()).save(r.optInt("id"), r.optString("role"), r.optString("token"));
            openHome();
        }, error -> {
            if (!isAdded()) return;
            String message = "Cannot reach server";
            if (error.networkResponse != null) {
                try {
                    message = new JSONObject(new String(error.networkResponse.data)).getString("error");
                } catch (JSONException e) { message = "Server error"; }
            }
            Toast.makeText(requireContext(), message, Toast.LENGTH_LONG).show();
        }));
    }

    private void openHome() {
        NavHostFragment.findNavController(this).navigate(R.id.toHome);
    }
}
