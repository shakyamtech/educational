<x-frontend-layout>
    <div style="background-color: #f8fafc; min-height: 80vh; font-family: 'Inter', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; padding-bottom: 50px;">

        <div style="background-color: #1e3a8a; padding: 70px 20px; text-align: center; color: white; border-bottom: 6px solid #fcc419;">
            <div style="max-width: 1000px; margin: 0 auto;">
                <h1 style="font-size: 36px; color: white; font-weight: 900; margin: 0; text-transform: uppercase; letter-spacing: 2px;">Search Results</h1>
                <p style="font-size: 18px; color: #bfdbfe; margin-top: 10px; font-weight: 500;">
                    Showing programs for: <span style="color: #fcc419;">"{{ $query }}"</span>
                </p>
            </div>
        </div>

        <div style="max-width: 1200px; margin: -50px auto 0 auto; padding: 0 20px;">

            @if($courses->isEmpty())
                <div style="background: white; padding: 60px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: center; border: 1px solid #e2e8f0;">
                    <p style="color: #64748b; font-size: 20px; font-weight: 500;">No matching courses found. Try a different keyword.</p>
                </div>
            @else
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 35px;">
                    @foreach($courses as $course)
                        <div style="background: white; width: 100%; max-width: 380px; min-height: 440px; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.08); overflow: hidden; display: flex; flex-direction: column; border: 1px solid #f1f5f9; transition: all 0.3s ease;">

                            <div style="height: 12px; background: linear-gradient(to right, #1e3a8a, #2563eb);"></div>

                            <div style="padding: 40px 30px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <div style="align-self: flex-start; background: #fef9c3; color: #854d0e; font-size: 12px; font-weight: 800; padding: 6px 14px; border-radius: 50px; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid #fde047; display: inline-block;">
                                        Professional Training
                                    </div>

                                    <h3 style="font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 20px; line-height: 1.2; letter-spacing: -0.5px;">
                                        {{ $course->title }}
                                    </h3>

                                    <p style="color: #475569; font-size: 16px; line-height: 1.7; margin-bottom: 30px;">
                                        {{ Str::limit($course->description, 140) ?? 'Advance your professional technical skills with industry-standard certification at our Lagankhel institute.' }}
                                    </p>
                                </div>

                              <a href="{{ url('/courses/'.$course->slug) }}"
                                style="display: block; width: 100%; background-color: #fcc419; color: #1e3a8a; text-align: center; font-weight: 900; padding: 18px; border-radius: 14px; text-decoration: none;">
                                    View Full Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-frontend-layout>
