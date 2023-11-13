import { MapElementFactory } from "vue2-google-maps";

export default MapElementFactory({
  name: 'directionsRenderer',

  ctr: () => window.google.maps.DirectionsRenderer,

  events: [],

  mappedProps: {
    routeIndex: { type: Number },
    options: { type: Object },
    panel: { },
    directions: { type: Object },
  },

  props: {
    origin: { type: [Object, Array] },
    destination: { type: [Object, Array] },
    waypoints: {type: Array},
    travelMode: { type: String },
    optimizeWaypoints: {type: Boolean}
  },

  afterCreate(directionsRenderer) {
    
    let directionsService = new window.google.maps.DirectionsService();

    let { origin, destination, travelMode, waypoints, optimizeWaypoints } = this;
    console.log(waypoints);
    //if (!origin || !destination || !travelMode || !waypoints) return;
    directionsService.route(
      {
        origin,
        destination,
        travelMode,
        waypoints,
        optimizeWaypoints,
      },
      (response, status) => {
        console.log(status);
        if (status !== "OK") return;
        directionsRenderer.setDirections(response);
      }
    );
    // this.$watch(
    //   () => [this.origin, this.destination, this.travelMode, this.waypoints, this.optimizeWaypoints],
    //   () => {

    //     let { origin, destination, travelMode, waypoints, optimizeWaypoints } = this;
        
    //     if (!origin || !destination || !travelMode || !waypoints) return;
    //     directionsService.route(
    //       {
    //         origin,
    //         destination,
    //         travelMode,
    //         waypoints,
    //         optimizeWaypoints,
    //       },
    //       (response, status) => {
    //         console.log(status);
    //         if (status !== "OK") return;
    //         directionsRenderer.setDirections(response);
    //       }
    //     );
    //   }
    // );
  },
});