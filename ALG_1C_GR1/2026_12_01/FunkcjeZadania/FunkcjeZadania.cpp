#include <iostream>
using namespace std;

/*
* Napisz fukcję, która przyjmuje 2 liczby
* całkowite i zwraca ich iloczyn
*/
int iloczyn(int skladnik_a, int skladnik_b) {
    int wynik = skladnik_a * skladnik_b;
    return wynik;
}

/*
* Napisz fukcję, która przyjmuje liczbę n i zwraca jej wartość bezwzględną. Funkcję nazwij wartBezw()
*/
int wartBezw(int n) {
    if (n < 0) {
        n = n * -1;
    }
    return n;
}

int main()
{
    cout << "4 x 8 = " << iloczyn(4, 8) << endl;
    cout << "|-3| = " << wartBezw(-3) << endl;

    return 0;
}