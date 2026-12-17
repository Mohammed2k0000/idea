 <div>
            <a href="{{ route('ideas.index', ['status' => 'pending']) }}" class="btn"
                style="{{ request('status') === 'pending'
                    ? 'background-color:#f39b0b; color:white;'
                    : 'background-color:transparent; color:#fff; border:1px solid #374151;' }}">
                Pending
            </a>
            <a href="{{ route('ideas.index', ['status' => 'in_progress']) }}"
                class="btn"
                style="{{ request('status') === 'in_progress'
                    ? 'background-color:#60a5fa; color:white;'
                    : 'background-color:transparent; color:#fff; border:1px solid #374151;' }}">
                In Progress
            </a>
            <a href="{{ route('ideas.index', ['status' => 'completed']) }}"
                class="btn"
                style="{{ request('status') === 'completed'
                    ? 'background-color:#4ade80; color:black;'
                    : 'background-color:transparent; color:#fff; border:1px solid #374151;' }}">
                Completed
            </a>
             <a href="{{ route('ideas.index') }}"
                class="btn"
                style="{{ !request('status')
                    ? 'background-color:#4ade80; color:black;'
                    : 'background-color:transparent; color:#fff; border:1px solid #374151;' }}">
                All
            </a>
        </div>
