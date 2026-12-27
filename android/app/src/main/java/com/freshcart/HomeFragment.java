package com.freshcart;

import android.os.Bundle;
import android.view.View;
import android.widget.TextView;
import androidx.fragment.app.Fragment;
import androidx.navigation.fragment.NavHostFragment;

public class HomeFragment extends Fragment {
    public HomeFragment() { super(R.layout.fragment_home); }

    @Override
    public void onViewCreated(View view, Bundle state) {
        Session session = new Session(requireContext());
        TextView title = view.findViewById(R.id.title);
        title.setText(session.role().equals("owner") ? "Owner home" : "Customer home");
        view.findViewById(R.id.logout).setOnClickListener(v -> {
            session.clear();
            NavHostFragment.findNavController(this).navigate(R.id.toLogin);
        });
    }
}
