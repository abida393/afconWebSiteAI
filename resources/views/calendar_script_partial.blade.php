
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calendarApp', (initialMatches) => ({
                matches: initialMatches,
                loading: false,
                filter: 'all',
                activeDay: null,
                init() {
                    // Set first day as active on load
                    if (this.matches.length > 0) {
                        this.activeDay = this.matches[0].date;
                    }
                },
                get filteredMatches() {
                    if (this.filter === 'all') return this.matches;
                    return this.matches.filter(day => {
                        return day.matches.some(match => {
                            if (this.filter === 'group') return match.stage === 'Group Stage';
                            if (this.filter === 'knockout') return match.stage !== 'Group Stage';
                            return true;
                        });
                    });
                }
            }));
        });
    </script>
