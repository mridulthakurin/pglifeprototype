
document.addEventListener("DOMContentLoaded", function () {

    class App extends React.Component {

        constructor(props) {
            super(props);

            this.state = {
                cityId: 1,
                properties: [],
                loading: true,
                error: false
            };
        }

        componentDidMount() {
            this.loadProperties(this.state.cityId);
        }

        loadProperties(cityId) {

            this.setState({
                cityId: cityId,
                properties: [],
                loading: true,
                error: false
            });

            fetch("../api/get_properties_by_city.php?city_id=" + cityId)
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {

                    this.setState({
                        properties: data,
                        loading: false,
                        error: false
                    });

                }.bind(this))
                .catch(function (error) {

                    console.error("API Error:", error);

                    this.setState({
                        loading: false,
                        error: true
                    });

                }.bind(this));
        }

        handleCityChange(event) {

            var cityId = Number(event.target.value);

            this.loadProperties(cityId);
        }

        render() {

            var cities = [
                {
                    id: 1,
                    name: "Delhi"
                },
                {
                    id: 2,
                    name: "Mumbai"
                },
                {
                    id: 3,
                    name: "Bengaluru"
                },
                {
                    id: 4,
                    name: "Hyderabad"
                }
            ];

            var properties = this.state.properties;

            return React.createElement(
                "div",
                {
                    className: "container"
                },

                React.createElement(
                    "h1",
                    {
                        className: "main-title"
                    },
                    "PG Life"
                ),

                React.createElement(
                    "p",
                    {
                        className: "intro"
                    },
                    "Find comfortable and affordable PG accommodation."
                ),

                React.createElement(
                    "div",
                    {
                        className: "form-group"
                    },

                    React.createElement(
                        "label",
                        {
                            htmlFor: "city-select"
                        },
                        "Select City"
                    ),

                    React.createElement(
                        "select",
                        {
                            id: "city-select",
                            className: "form-control",
                            value: this.state.cityId,
                            onChange: this.handleCityChange.bind(this)
                        },

                        cities.map(function (city) {

                            return React.createElement(
                                "option",
                                {
                                    key: city.id,
                                    value: city.id
                                },
                                city.name
                            );

                        })
                    )

                ),

                React.createElement(
                    "h2",
                    {
                        className: "city-title"
                    },
                    "PG Properties"
                ),

                !this.state.loading &&
                    !this.state.error &&
                    React.createElement(
                        "p",
                        {
                            className: "property-count"
                        },
                        properties.length + " Properties Found"
                    ),

                this.state.loading &&
                    React.createElement(
                        "p",
                        {
                            className: "message"
                        },
                        "Loading properties..."
                    ),

                this.state.error &&
                    React.createElement(
                        "p",
                        {
                            className: "error"
                        },
                        "Unable to load properties."
                    ),

                !this.state.loading &&
                    !this.state.error &&
                    properties.length === 0 &&
                    React.createElement(
                        "p",
                        {
                            className: "message"
                        },
                        "No properties found in this city."
                    ),

                React.createElement(
                    "div",
                    {
                        className: "row"
                    },

                    !this.state.loading &&
                        !this.state.error &&
                        properties.map(function (property) {

                            return React.createElement(
                                "div",
                                {
                                    className: "col-md-6",
                                    key: property.id
                                },

                                React.createElement(
                                    "div",
                                    {
                                        className: "property-card"
                                    },

                                    React.createElement(
                                        "h3",
                                        null,
                                        property.name
                                    ),

                                    React.createElement(
                                        "p",
                                        null,
                                        property.address
                                    ),

                                    React.createElement(
                                        "p",
                                        null,
                                        property.description
                                    ),

                                    React.createElement(
                                        "p",
                                        {
                                            className: "rent"
                                        },
                                        "Rent: ₹" + property.rent
                                    ),

                                    React.createElement(
                                        "p",
                                        null,
                                        "Rating: " + property.rating
                                    )

                                )

                            );

                        })

                )

            );
        }
    }

    ReactDOM.render(
        React.createElement(App),
        document.getElementById("react-root")
    );

});
