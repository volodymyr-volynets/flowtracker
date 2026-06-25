const nf_ft_event = async (type, name, options) => {
    console.log('nf_ft_event', type, name, options);
    // initialize
    if (type == 'init') {
        sessionStorage.setItem('ft_tracker_uuid', name);
        sessionStorage.setItem('ft_profile_tracking_host', options['ft_profile_tracking_host']);
        const result = await nf_ft_post(options['ft_profile_tracking_host'] + 'API/V1/FT/Track/_InitTracker', {
            ft_flow_uuid: sessionStorage.getItem('ft_flow_uuid'),
            ft_tracker_uuid: name,
            ft_event_url: window.location.href,
        });
        if (result.success) {
            sessionStorage.setItem('ft_flow_uuid', result.ft_flow_uuid);
        } else {
            console.log(result.error);
        }
    } else if (type == 'track') {
        const result = await nf_ft_post(sessionStorage.getItem('ft_profile_tracking_host') + 'API/V1/FT/Track/_Track', {
            ft_flow_uuid: sessionStorage.getItem('ft_flow_uuid'),
            ft_tracker_uuid: sessionStorage.getItem('ft_tracker_uuid'),
            ft_event_url: window.location.href,
            ft_event_name: name,
            ft_evtdetail_values: options ?? {},
        });
        if (!result.success) {
            console.log(result.error);
        }
    }
};

const nf_ft_post = async (url, params) => {
    const result = await fetch(url, {
        method: 'post',
        headers: {
            'Content-type': 'application/json',
        },
        body: JSON.stringify(params)
    })
        .then(response => response.json())
        .catch(error => console.error(error));
    return result;
};
